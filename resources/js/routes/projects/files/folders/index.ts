import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
import permissions from './permissions'
/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::store
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:113
 * @route '/projects/{project}/files/folders'
 */
export const store = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/projects/{project}/files/folders',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::store
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:113
 * @route '/projects/{project}/files/folders'
 */
store.url = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return store.definition.url
            .replace('{project}', parsedArgs.project.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::store
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:113
 * @route '/projects/{project}/files/folders'
 */
store.post = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::store
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:113
 * @route '/projects/{project}/files/folders'
 */
    const storeForm = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::store
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:113
 * @route '/projects/{project}/files/folders'
 */
        storeForm.post = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(args, options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::update
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:139
 * @route '/projects/{project}/files/folders/{folder}'
 */
export const update = (args: { project: number | { id: number }, folder: number | { id: number } } | [project: number | { id: number }, folder: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/projects/{project}/files/folders/{folder}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::update
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:139
 * @route '/projects/{project}/files/folders/{folder}'
 */
update.url = (args: { project: number | { id: number }, folder: number | { id: number } } | [project: number | { id: number }, folder: number | { id: number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    project: args[0],
                    folder: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        project: typeof args.project === 'object'
                ? args.project.id
                : args.project,
                                folder: typeof args.folder === 'object'
                ? args.folder.id
                : args.folder,
                }

    return update.definition.url
            .replace('{project}', parsedArgs.project.toString())
            .replace('{folder}', parsedArgs.folder.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::update
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:139
 * @route '/projects/{project}/files/folders/{folder}'
 */
update.put = (args: { project: number | { id: number }, folder: number | { id: number } } | [project: number | { id: number }, folder: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::update
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:139
 * @route '/projects/{project}/files/folders/{folder}'
 */
    const updateForm = (args: { project: number | { id: number }, folder: number | { id: number } } | [project: number | { id: number }, folder: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::update
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:139
 * @route '/projects/{project}/files/folders/{folder}'
 */
        updateForm.put = (args: { project: number | { id: number }, folder: number | { id: number } } | [project: number | { id: number }, folder: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update.form = updateForm
const folders = {
    store: Object.assign(store, store),
update: Object.assign(update, update),
permissions: Object.assign(permissions, permissions),
}

export default folders