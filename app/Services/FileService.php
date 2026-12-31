<?php

namespace App\Services;

use App\Models\Board;
use App\Models\Card;
use App\Models\Comment;
use App\Models\File;
use App\Models\Folder;
use App\Models\Project;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;

class FileService
{
    private const DISK = 'local';

    /**
     * Полиморфно привязывает загруженный файл к сущности, автосоздавая дерево папок
     * и переименовывая файл при коллизии имени.
     */
    public function attach(Model $fileable, UploadedFile $file, ?Folder $folder = null): File
    {
        $targetFolder = $folder ?? $this->resolveFolder($fileable);

        $originalName = $file->getClientOriginalName();
        $name = $this->uniqueName($targetFolder, $originalName);
        $path = 'files/'.$targetFolder->id.'/'.$name;

        Storage::disk(self::DISK)->putFileAs('files/'.$targetFolder->id, $file, $name);

        return File::query()->create([
            'name' => $name,
            'original_name' => $originalName,
            'path' => $path,
            'fileable_type' => $fileable::class,
            'fileable_id' => $fileable->getKey(),
            'folder_id' => $targetFolder->id,
            'uploaded_by' => Auth::id(),
            'is_archived' => false,
            'created_at' => now(),
        ]);
    }

    /**
     * Дерево папок: project → board → card → comment.
     */
    public function resolveFolder(Model $fileable): Folder
    {
        if ($fileable instanceof Project) {
            return $this->projectFolder($fileable);
        }

        if ($fileable instanceof Board) {
            return $this->boardFolder($fileable);
        }

        if ($fileable instanceof Card) {
            return $this->cardFolder($fileable);
        }

        if ($fileable instanceof Comment) {
            return $this->commentFolder($fileable);
        }

        throw new InvalidArgumentException('Неподдерживаемый тип сущности для файла: '.$fileable::class);
    }

    private function projectFolder(Project $project): Folder
    {
        return $this->firstOrCreateFolder(Project::class, $project->getKey(), null, $project->name);
    }

    private function boardFolder(Board $board): Folder
    {
        $projectFolder = $this->projectFolder($board->project);

        return $this->firstOrCreateFolder(Board::class, $board->getKey(), $projectFolder->id, $board->name);
    }

    private function cardFolder(Card $card): Folder
    {
        $boardFolder = $this->boardFolder($card->board);

        return $this->firstOrCreateFolder(
            Board::class,
            $card->board_id,
            $boardFolder->id,
            $card->title.' #'.$card->id,
        );
    }

    private function commentFolder(Comment $comment): Folder
    {
        $commentable = $comment->commentable;

        if ($commentable instanceof Card) {
            $parent = $this->cardFolder($commentable);
            $folderableType = Board::class;
            $folderableId = $commentable->board_id;
        } elseif ($commentable instanceof Board) {
            $parent = $this->boardFolder($commentable);
            $folderableType = Board::class;
            $folderableId = $commentable->id;
        } elseif ($commentable instanceof Project) {
            $parent = $this->projectFolder($commentable);
            $folderableType = Project::class;
            $folderableId = $commentable->id;
        } else {
            throw new InvalidArgumentException('Комментарий не привязан к сущности проекта');
        }

        return $this->firstOrCreateFolder(
            $folderableType,
            $folderableId,
            $parent->id,
            'Комментарий #'.$comment->id,
        );
    }

    private function firstOrCreateFolder(
        string $folderableType,
        int $folderableId,
        ?int $parentId,
        string $name,
    ): Folder {
        return Folder::query()->firstOrCreate([
            'folderable_type' => $folderableType,
            'folderable_id' => $folderableId,
            'parent_id' => $parentId,
            'name' => $name,
        ]);
    }

    private function uniqueName(Folder $folder, string $originalName): string
    {
        $base = pathinfo($originalName, PATHINFO_FILENAME);
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $candidate = $originalName;
        $counter = 0;

        while ($this->nameExists($folder, $candidate)) {
            $counter++;
            $candidate = $extension !== ''
                ? "{$base}_{$counter}.{$extension}"
                : "{$base}_{$counter}";
        }

        return $candidate;
    }

    private function nameExists(Folder $folder, string $name): bool
    {
        if (File::withTrashed()->where('folder_id', $folder->id)->where('name', $name)->exists()) {
            return true;
        }

        return Storage::disk(self::DISK)->exists('files/'.$folder->id.'/'.$name);
    }
}
