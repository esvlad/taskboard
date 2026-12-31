import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
import files from './files'
/**
* @see \App\Http\Controllers\Projects\Boards\BoardController::index
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:23
 * @route '/projects/{project}/boards'
 */
export const index = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/projects/{project}/boards',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Projects\Boards\BoardController::index
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:23
 * @route '/projects/{project}/boards'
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
* @see \App\Http\Controllers\Projects\Boards\BoardController::index
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:23
 * @route '/projects/{project}/boards'
 */
index.get = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Projects\Boards\BoardController::index
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:23
 * @route '/projects/{project}/boards'
 */
index.head = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Projects\Boards\BoardController::index
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:23
 * @route '/projects/{project}/boards'
 */
    const indexForm = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Projects\Boards\BoardController::index
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:23
 * @route '/projects/{project}/boards'
 */
        indexForm.get = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Projects\Boards\BoardController::index
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:23
 * @route '/projects/{project}/boards'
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
* @see \App\Http\Controllers\Projects\Boards\BoardController::store
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:51
 * @route '/projects/{project}/boards'
 */
export const store = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/projects/{project}/boards',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Projects\Boards\BoardController::store
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:51
 * @route '/projects/{project}/boards'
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
* @see \App\Http\Controllers\Projects\Boards\BoardController::store
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:51
 * @route '/projects/{project}/boards'
 */
store.post = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Projects\Boards\BoardController::store
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:51
 * @route '/projects/{project}/boards'
 */
    const storeForm = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Projects\Boards\BoardController::store
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:51
 * @route '/projects/{project}/boards'
 */
        storeForm.post = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(args, options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Projects\Boards\BoardController::show
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:106
 * @route '/projects/{project}/boards/{board}'
 */
export const show = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/projects/{project}/boards/{board}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Projects\Boards\BoardController::show
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:106
 * @route '/projects/{project}/boards/{board}'
 */
show.url = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions) => {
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

    return show.definition.url
            .replace('{project}', parsedArgs.project.toString())
            .replace('{board}', parsedArgs.board.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Projects\Boards\BoardController::show
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:106
 * @route '/projects/{project}/boards/{board}'
 */
show.get = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Projects\Boards\BoardController::show
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:106
 * @route '/projects/{project}/boards/{board}'
 */
show.head = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Projects\Boards\BoardController::show
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:106
 * @route '/projects/{project}/boards/{board}'
 */
    const showForm = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Projects\Boards\BoardController::show
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:106
 * @route '/projects/{project}/boards/{board}'
 */
        showForm.get = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Projects\Boards\BoardController::show
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:106
 * @route '/projects/{project}/boards/{board}'
 */
        showForm.head = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
/**
* @see \App\Http\Controllers\Projects\Boards\BoardController::update
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:192
 * @route '/projects/{project}/boards/{board}'
 */
export const update = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/projects/{project}/boards/{board}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Projects\Boards\BoardController::update
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:192
 * @route '/projects/{project}/boards/{board}'
 */
update.url = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions) => {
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

    return update.definition.url
            .replace('{project}', parsedArgs.project.toString())
            .replace('{board}', parsedArgs.board.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Projects\Boards\BoardController::update
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:192
 * @route '/projects/{project}/boards/{board}'
 */
update.put = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Projects\Boards\BoardController::update
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:192
 * @route '/projects/{project}/boards/{board}'
 */
    const updateForm = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Projects\Boards\BoardController::update
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:192
 * @route '/projects/{project}/boards/{board}'
 */
        updateForm.put = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update.form = updateForm
/**
* @see \App\Http\Controllers\Projects\Boards\BoardController::destroy
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:221
 * @route '/projects/{project}/boards/{board}'
 */
export const destroy = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/projects/{project}/boards/{board}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Projects\Boards\BoardController::destroy
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:221
 * @route '/projects/{project}/boards/{board}'
 */
destroy.url = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions) => {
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

    return destroy.definition.url
            .replace('{project}', parsedArgs.project.toString())
            .replace('{board}', parsedArgs.board.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Projects\Boards\BoardController::destroy
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:221
 * @route '/projects/{project}/boards/{board}'
 */
destroy.delete = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Projects\Boards\BoardController::destroy
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:221
 * @route '/projects/{project}/boards/{board}'
 */
    const destroyForm = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Projects\Boards\BoardController::destroy
 * @see app/Http/Controllers/Projects/Boards/BoardController.php:221
 * @route '/projects/{project}/boards/{board}'
 */
        destroyForm.delete = (args: { project: number | { id: number }, board: number | { id: number } } | [project: number | { id: number }, board: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
const boards = {
    index: Object.assign(index, index),
store: Object.assign(store, store),
show: Object.assign(show, show),
update: Object.assign(update, update),
destroy: Object.assign(destroy, destroy),
files: Object.assign(files, files),
}

export default boards