import ProjectFilesController from './ProjectFilesController'
import ArchiveController from './ArchiveController'
const Files = {
    ProjectFilesController: Object.assign(ProjectFilesController, ProjectFilesController),
ArchiveController: Object.assign(ArchiveController, ArchiveController),
}

export default Files