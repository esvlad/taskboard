import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::store
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:197
 * @route '/projects/{project}/files/{file}/deletion-request'
 */
export const store = (args: { project: number | { id: number }, file: number | { id: number } } | [project: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/projects/{project}/files/{file}/deletion-request',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::store
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:197
 * @route '/projects/{project}/files/{file}/deletion-request'
 */
store.url = (args: { project: number | { id: number }, file: number | { id: number } } | [project: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    project: args[0],
                    file: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        project: typeof args.project === 'object'
                ? args.project.id
                : args.project,
                                file: typeof args.file === 'object'
                ? args.file.id
                : args.file,
                }

    return store.definition.url
            .replace('{project}', parsedArgs.project.toString())
            .replace('{file}', parsedArgs.file.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::store
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:197
 * @route '/projects/{project}/files/{file}/deletion-request'
 */
store.post = (args: { project: number | { id: number }, file: number | { id: number } } | [project: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::store
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:197
 * @route '/projects/{project}/files/{file}/deletion-request'
 */
    const storeForm = (args: { project: number | { id: number }, file: number | { id: number } } | [project: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::store
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:197
 * @route '/projects/{project}/files/{file}/deletion-request'
 */
        storeForm.post = (args: { project: number | { id: number }, file: number | { id: number } } | [project: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(args, options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::update
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:216
 * @route '/projects/{project}/files/deletion-requests/{deletionRequest}'
 */
export const update = (args: { project: number | { id: number }, deletionRequest: number | { id: number } } | [project: number | { id: number }, deletionRequest: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

update.definition = {
    methods: ["patch"],
    url: '/projects/{project}/files/deletion-requests/{deletionRequest}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::update
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:216
 * @route '/projects/{project}/files/deletion-requests/{deletionRequest}'
 */
update.url = (args: { project: number | { id: number }, deletionRequest: number | { id: number } } | [project: number | { id: number }, deletionRequest: number | { id: number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    project: args[0],
                    deletionRequest: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        project: typeof args.project === 'object'
                ? args.project.id
                : args.project,
                                deletionRequest: typeof args.deletionRequest === 'object'
                ? args.deletionRequest.id
                : args.deletionRequest,
                }

    return update.definition.url
            .replace('{project}', parsedArgs.project.toString())
            .replace('{deletionRequest}', parsedArgs.deletionRequest.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::update
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:216
 * @route '/projects/{project}/files/deletion-requests/{deletionRequest}'
 */
update.patch = (args: { project: number | { id: number }, deletionRequest: number | { id: number } } | [project: number | { id: number }, deletionRequest: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::update
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:216
 * @route '/projects/{project}/files/deletion-requests/{deletionRequest}'
 */
    const updateForm = (args: { project: number | { id: number }, deletionRequest: number | { id: number } } | [project: number | { id: number }, deletionRequest: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PATCH',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::update
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:216
 * @route '/projects/{project}/files/deletion-requests/{deletionRequest}'
 */
        updateForm.patch = (args: { project: number | { id: number }, deletionRequest: number | { id: number } } | [project: number | { id: number }, deletionRequest: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PATCH',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update.form = updateForm
const deletionRequests = {
    store: Object.assign(store, store),
update: Object.assign(update, update),
}

export default deletionRequests