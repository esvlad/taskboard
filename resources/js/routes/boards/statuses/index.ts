import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::index
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:27
 * @route '/boards/{board}/statuses'
 */
export const index = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/boards/{board}/statuses',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::index
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:27
 * @route '/boards/{board}/statuses'
 */
index.url = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { board: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { board: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    board: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        board: typeof args.board === 'object'
                ? args.board.id
                : args.board,
                }

    return index.definition.url
            .replace('{board}', parsedArgs.board.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::index
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:27
 * @route '/boards/{board}/statuses'
 */
index.get = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::index
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:27
 * @route '/boards/{board}/statuses'
 */
index.head = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::index
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:27
 * @route '/boards/{board}/statuses'
 */
    const indexForm = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::index
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:27
 * @route '/boards/{board}/statuses'
 */
        indexForm.get = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::index
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:27
 * @route '/boards/{board}/statuses'
 */
        indexForm.head = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Http\Controllers\Boards\Statuses\StatusController::store
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:60
 * @route '/boards/{board}/statuses'
 */
export const store = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/boards/{board}/statuses',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::store
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:60
 * @route '/boards/{board}/statuses'
 */
store.url = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { board: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { board: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    board: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        board: typeof args.board === 'object'
                ? args.board.id
                : args.board,
                }

    return store.definition.url
            .replace('{board}', parsedArgs.board.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::store
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:60
 * @route '/boards/{board}/statuses'
 */
store.post = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::store
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:60
 * @route '/boards/{board}/statuses'
 */
    const storeForm = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::store
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:60
 * @route '/boards/{board}/statuses'
 */
        storeForm.post = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(args, options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::reorder
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:107
 * @route '/boards/{board}/statuses/reorder'
 */
export const reorder = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reorder.url(args, options),
    method: 'post',
})

reorder.definition = {
    methods: ["post"],
    url: '/boards/{board}/statuses/reorder',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::reorder
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:107
 * @route '/boards/{board}/statuses/reorder'
 */
reorder.url = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { board: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { board: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    board: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        board: typeof args.board === 'object'
                ? args.board.id
                : args.board,
                }

    return reorder.definition.url
            .replace('{board}', parsedArgs.board.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::reorder
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:107
 * @route '/boards/{board}/statuses/reorder'
 */
reorder.post = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reorder.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::reorder
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:107
 * @route '/boards/{board}/statuses/reorder'
 */
    const reorderForm = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: reorder.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::reorder
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:107
 * @route '/boards/{board}/statuses/reorder'
 */
        reorderForm.post = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: reorder.url(args, options),
            method: 'post',
        })
    
    reorder.form = reorderForm
/**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::update
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:81
 * @route '/boards/{board}/statuses/{status}'
 */
export const update = (args: { board: number | { id: number }, status: number | { id: number } } | [board: number | { id: number }, status: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/boards/{board}/statuses/{status}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::update
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:81
 * @route '/boards/{board}/statuses/{status}'
 */
update.url = (args: { board: number | { id: number }, status: number | { id: number } } | [board: number | { id: number }, status: number | { id: number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    board: args[0],
                    status: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        board: typeof args.board === 'object'
                ? args.board.id
                : args.board,
                                status: typeof args.status === 'object'
                ? args.status.id
                : args.status,
                }

    return update.definition.url
            .replace('{board}', parsedArgs.board.toString())
            .replace('{status}', parsedArgs.status.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::update
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:81
 * @route '/boards/{board}/statuses/{status}'
 */
update.put = (args: { board: number | { id: number }, status: number | { id: number } } | [board: number | { id: number }, status: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::update
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:81
 * @route '/boards/{board}/statuses/{status}'
 */
    const updateForm = (args: { board: number | { id: number }, status: number | { id: number } } | [board: number | { id: number }, status: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::update
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:81
 * @route '/boards/{board}/statuses/{status}'
 */
        updateForm.put = (args: { board: number | { id: number }, status: number | { id: number } } | [board: number | { id: number }, status: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \App\Http\Controllers\Boards\Statuses\StatusController::destroy
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:135
 * @route '/boards/{board}/statuses/{status}'
 */
export const destroy = (args: { board: number | { id: number }, status: number | { id: number } } | [board: number | { id: number }, status: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/boards/{board}/statuses/{status}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::destroy
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:135
 * @route '/boards/{board}/statuses/{status}'
 */
destroy.url = (args: { board: number | { id: number }, status: number | { id: number } } | [board: number | { id: number }, status: number | { id: number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    board: args[0],
                    status: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        board: typeof args.board === 'object'
                ? args.board.id
                : args.board,
                                status: typeof args.status === 'object'
                ? args.status.id
                : args.status,
                }

    return destroy.definition.url
            .replace('{board}', parsedArgs.board.toString())
            .replace('{status}', parsedArgs.status.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::destroy
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:135
 * @route '/boards/{board}/statuses/{status}'
 */
destroy.delete = (args: { board: number | { id: number }, status: number | { id: number } } | [board: number | { id: number }, status: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::destroy
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:135
 * @route '/boards/{board}/statuses/{status}'
 */
    const destroyForm = (args: { board: number | { id: number }, status: number | { id: number } } | [board: number | { id: number }, status: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Boards\Statuses\StatusController::destroy
 * @see app/Http/Controllers/Boards/Statuses/StatusController.php:135
 * @route '/boards/{board}/statuses/{status}'
 */
        destroyForm.delete = (args: { board: number | { id: number }, status: number | { id: number } } | [board: number | { id: number }, status: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
const statuses = {
    index: Object.assign(index, index),
store: Object.assign(store, store),
reorder: Object.assign(reorder, reorder),
update: Object.assign(update, update),
destroy: Object.assign(destroy, destroy),
}

export default statuses