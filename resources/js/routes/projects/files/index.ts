import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
import folders from './folders'
import deletionRequests from './deletion-requests'
import files from './files'
import archive from './archive'
/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::index
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:32
 * @route '/projects/{project}/files'
 */
export const index = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/projects/{project}/files',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::index
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:32
 * @route '/projects/{project}/files'
 */
index.url = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { project: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { project: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    project: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        project: typeof args.project === 'object'
                ? args.project.id
                : args.project,
                }

    return index.definition.url
            .replace('{project}', parsedArgs.project.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::index
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:32
 * @route '/projects/{project}/files'
 */
index.get = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::index
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:32
 * @route '/projects/{project}/files'
 */
index.head = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::index
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:32
 * @route '/projects/{project}/files'
 */
    const indexForm = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::index
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:32
 * @route '/projects/{project}/files'
 */
        indexForm.get = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::index
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:32
 * @route '/projects/{project}/files'
 */
        indexForm.head = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index.form = indexForm
/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::upload
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:184
 * @route '/projects/{project}/files/upload'
 */
export const upload = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: upload.url(args, options),
    method: 'post',
})

upload.definition = {
    methods: ["post"],
    url: '/projects/{project}/files/upload',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::upload
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:184
 * @route '/projects/{project}/files/upload'
 */
upload.url = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { project: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { project: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    project: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        project: typeof args.project === 'object'
                ? args.project.id
                : args.project,
                }

    return upload.definition.url
            .replace('{project}', parsedArgs.project.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::upload
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:184
 * @route '/projects/{project}/files/upload'
 */
upload.post = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: upload.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::upload
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:184
 * @route '/projects/{project}/files/upload'
 */
    const uploadForm = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: upload.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::upload
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:184
 * @route '/projects/{project}/files/upload'
 */
        uploadForm.post = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: upload.url(args, options),
            method: 'post',
        })
    
    upload.form = uploadForm
const filesNamespace = {
    index: Object.assign(index, index),
folders: Object.assign(folders, folders),
upload: Object.assign(upload, upload),
deletionRequests: Object.assign(deletionRequests, deletionRequests),
files: Object.assign(files, files),
archive: Object.assign(archive, archive),
}

export default filesNamespace