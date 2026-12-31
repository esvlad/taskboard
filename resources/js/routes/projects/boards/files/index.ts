import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Projects\Boards\BoardFilesController::index
 * @see app/Http/Controllers/Projects/Boards/BoardFilesController.php:23
 * @route '/projects/{project}/boards/{board}/files'
 */
export const index = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/projects/{project}/boards/{board}/files',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Projects\Boards\BoardFilesController::index
 * @see app/Http/Controllers/Projects/Boards/BoardFilesController.php:23
 * @route '/projects/{project}/boards/{board}/files'
 */
index.url = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    project: args[0],
                    board: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        project: typeof args.project === 'object'
                ? args.project.id
                : args.project,
                                board: typeof args.board === 'object'
                ? args.board.id
                : args.board,
                }

    return index.definition.url
            .replace('{project}', parsedArgs.project.toString())
            .replace('{board}', parsedArgs.board.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Projects\Boards\BoardFilesController::index
 * @see app/Http/Controllers/Projects/Boards/BoardFilesController.php:23
 * @route '/projects/{project}/boards/{board}/files'
 */
index.get = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Projects\Boards\BoardFilesController::index
 * @see app/Http/Controllers/Projects/Boards/BoardFilesController.php:23
 * @route '/projects/{project}/boards/{board}/files'
 */
index.head = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Projects\Boards\BoardFilesController::index
 * @see app/Http/Controllers/Projects/Boards/BoardFilesController.php:23
 * @route '/projects/{project}/boards/{board}/files'
 */
    const indexForm = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Projects\Boards\BoardFilesController::index
 * @see app/Http/Controllers/Projects/Boards/BoardFilesController.php:23
 * @route '/projects/{project}/boards/{board}/files'
 */
        indexForm.get = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Projects\Boards\BoardFilesController::index
 * @see app/Http/Controllers/Projects/Boards/BoardFilesController.php:23
 * @route '/projects/{project}/boards/{board}/files'
 */
        indexForm.head = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Http\Controllers\Projects\Boards\BoardFilesController::upload
 * @see app/Http/Controllers/Projects/Boards/BoardFilesController.php:71
 * @route '/projects/{project}/boards/{board}/files/upload'
 */
export const upload = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: upload.url(args, options),
    method: 'post',
})

upload.definition = {
    methods: ["post"],
    url: '/projects/{project}/boards/{board}/files/upload',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Projects\Boards\BoardFilesController::upload
 * @see app/Http/Controllers/Projects/Boards/BoardFilesController.php:71
 * @route '/projects/{project}/boards/{board}/files/upload'
 */
upload.url = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    project: args[0],
                    board: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        project: typeof args.project === 'object'
                ? args.project.id
                : args.project,
                                board: typeof args.board === 'object'
                ? args.board.id
                : args.board,
                }

    return upload.definition.url
            .replace('{project}', parsedArgs.project.toString())
            .replace('{board}', parsedArgs.board.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Projects\Boards\BoardFilesController::upload
 * @see app/Http/Controllers/Projects/Boards/BoardFilesController.php:71
 * @route '/projects/{project}/boards/{board}/files/upload'
 */
upload.post = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: upload.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Projects\Boards\BoardFilesController::upload
 * @see app/Http/Controllers/Projects/Boards/BoardFilesController.php:71
 * @route '/projects/{project}/boards/{board}/files/upload'
 */
    const uploadForm = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: upload.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Projects\Boards\BoardFilesController::upload
 * @see app/Http/Controllers/Projects/Boards/BoardFilesController.php:71
 * @route '/projects/{project}/boards/{board}/files/upload'
 */
        uploadForm.post = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: upload.url(args, options),
            method: 'post',
        })
    
    upload.form = uploadForm
const files = {
    index: Object.assign(index, index),
upload: Object.assign(upload, upload),
}

export default files