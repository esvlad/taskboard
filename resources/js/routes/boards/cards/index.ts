import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
import checklists from './checklists'
import task from './task'
/**
* @see \App\Http\Controllers\Boards\Cards\CardController::index
 * @see app/Http/Controllers/Boards/Cards/CardController.php:30
 * @route '/boards/{board}/cards'
 */
export const index = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/boards/{board}/cards',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Boards\Cards\CardController::index
 * @see app/Http/Controllers/Boards/Cards/CardController.php:30
 * @route '/boards/{board}/cards'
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
* @see \App\Http\Controllers\Boards\Cards\CardController::index
 * @see app/Http/Controllers/Boards/Cards/CardController.php:30
 * @route '/boards/{board}/cards'
 */
index.get = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Boards\Cards\CardController::index
 * @see app/Http/Controllers/Boards/Cards/CardController.php:30
 * @route '/boards/{board}/cards'
 */
index.head = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Boards\Cards\CardController::index
 * @see app/Http/Controllers/Boards/Cards/CardController.php:30
 * @route '/boards/{board}/cards'
 */
    const indexForm = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Boards\Cards\CardController::index
 * @see app/Http/Controllers/Boards/Cards/CardController.php:30
 * @route '/boards/{board}/cards'
 */
        indexForm.get = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Boards\Cards\CardController::index
 * @see app/Http/Controllers/Boards/Cards/CardController.php:30
 * @route '/boards/{board}/cards'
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
* @see \App\Http\Controllers\Boards\Cards\CardController::store
 * @see app/Http/Controllers/Boards/Cards/CardController.php:163
 * @route '/boards/{board}/cards'
 */
export const store = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/boards/{board}/cards',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Boards\Cards\CardController::store
 * @see app/Http/Controllers/Boards/Cards/CardController.php:163
 * @route '/boards/{board}/cards'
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
* @see \App\Http\Controllers\Boards\Cards\CardController::store
 * @see app/Http/Controllers/Boards/Cards/CardController.php:163
 * @route '/boards/{board}/cards'
 */
store.post = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Boards\Cards\CardController::store
 * @see app/Http/Controllers/Boards/Cards/CardController.php:163
 * @route '/boards/{board}/cards'
 */
    const storeForm = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Boards\Cards\CardController::store
 * @see app/Http/Controllers/Boards/Cards/CardController.php:163
 * @route '/boards/{board}/cards'
 */
        storeForm.post = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(args, options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Boards\Cards\CardController::reorder
 * @see app/Http/Controllers/Boards/Cards/CardController.php:262
 * @route '/boards/{board}/cards/reorder'
 */
export const reorder = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reorder.url(args, options),
    method: 'post',
})

reorder.definition = {
    methods: ["post"],
    url: '/boards/{board}/cards/reorder',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Boards\Cards\CardController::reorder
 * @see app/Http/Controllers/Boards/Cards/CardController.php:262
 * @route '/boards/{board}/cards/reorder'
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
* @see \App\Http\Controllers\Boards\Cards\CardController::reorder
 * @see app/Http/Controllers/Boards/Cards/CardController.php:262
 * @route '/boards/{board}/cards/reorder'
 */
reorder.post = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reorder.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Boards\Cards\CardController::reorder
 * @see app/Http/Controllers/Boards/Cards/CardController.php:262
 * @route '/boards/{board}/cards/reorder'
 */
    const reorderForm = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: reorder.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Boards\Cards\CardController::reorder
 * @see app/Http/Controllers/Boards/Cards/CardController.php:262
 * @route '/boards/{board}/cards/reorder'
 */
        reorderForm.post = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: reorder.url(args, options),
            method: 'post',
        })
    
    reorder.form = reorderForm
/**
* @see \App\Http\Controllers\Boards\Cards\CardController::update
 * @see app/Http/Controllers/Boards/Cards/CardController.php:198
 * @route '/boards/{board}/cards/{card}'
 */
export const update = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/boards/{board}/cards/{card}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Boards\Cards\CardController::update
 * @see app/Http/Controllers/Boards/Cards/CardController.php:198
 * @route '/boards/{board}/cards/{card}'
 */
update.url = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    board: args[0],
                    card: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        board: typeof args.board === 'object'
                ? args.board.id
                : args.board,
                                card: typeof args.card === 'object'
                ? args.card.id
                : args.card,
                }

    return update.definition.url
            .replace('{board}', parsedArgs.board.toString())
            .replace('{card}', parsedArgs.card.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Boards\Cards\CardController::update
 * @see app/Http/Controllers/Boards/Cards/CardController.php:198
 * @route '/boards/{board}/cards/{card}'
 */
update.put = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Boards\Cards\CardController::update
 * @see app/Http/Controllers/Boards/Cards/CardController.php:198
 * @route '/boards/{board}/cards/{card}'
 */
    const updateForm = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Boards\Cards\CardController::update
 * @see app/Http/Controllers/Boards/Cards/CardController.php:198
 * @route '/boards/{board}/cards/{card}'
 */
        updateForm.put = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \App\Http\Controllers\Boards\Cards\CardController::destroy
 * @see app/Http/Controllers/Boards/Cards/CardController.php:215
 * @route '/boards/{board}/cards/{card}'
 */
export const destroy = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/boards/{board}/cards/{card}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Boards\Cards\CardController::destroy
 * @see app/Http/Controllers/Boards/Cards/CardController.php:215
 * @route '/boards/{board}/cards/{card}'
 */
destroy.url = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    board: args[0],
                    card: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        board: typeof args.board === 'object'
                ? args.board.id
                : args.board,
                                card: typeof args.card === 'object'
                ? args.card.id
                : args.card,
                }

    return destroy.definition.url
            .replace('{board}', parsedArgs.board.toString())
            .replace('{card}', parsedArgs.card.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Boards\Cards\CardController::destroy
 * @see app/Http/Controllers/Boards/Cards/CardController.php:215
 * @route '/boards/{board}/cards/{card}'
 */
destroy.delete = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Boards\Cards\CardController::destroy
 * @see app/Http/Controllers/Boards/Cards/CardController.php:215
 * @route '/boards/{board}/cards/{card}'
 */
    const destroyForm = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Boards\Cards\CardController::destroy
 * @see app/Http/Controllers/Boards/Cards/CardController.php:215
 * @route '/boards/{board}/cards/{card}'
 */
        destroyForm.delete = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
/**
* @see \App\Http\Controllers\Boards\Cards\CardController::move
 * @see app/Http/Controllers/Boards/Cards/CardController.php:226
 * @route '/boards/{board}/cards/{card}/move'
 */
export const move = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: move.url(args, options),
    method: 'post',
})

move.definition = {
    methods: ["post"],
    url: '/boards/{board}/cards/{card}/move',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Boards\Cards\CardController::move
 * @see app/Http/Controllers/Boards/Cards/CardController.php:226
 * @route '/boards/{board}/cards/{card}/move'
 */
move.url = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    board: args[0],
                    card: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        board: typeof args.board === 'object'
                ? args.board.id
                : args.board,
                                card: typeof args.card === 'object'
                ? args.card.id
                : args.card,
                }

    return move.definition.url
            .replace('{board}', parsedArgs.board.toString())
            .replace('{card}', parsedArgs.card.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Boards\Cards\CardController::move
 * @see app/Http/Controllers/Boards/Cards/CardController.php:226
 * @route '/boards/{board}/cards/{card}/move'
 */
move.post = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: move.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Boards\Cards\CardController::move
 * @see app/Http/Controllers/Boards/Cards/CardController.php:226
 * @route '/boards/{board}/cards/{card}/move'
 */
    const moveForm = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: move.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Boards\Cards\CardController::move
 * @see app/Http/Controllers/Boards/Cards/CardController.php:226
 * @route '/boards/{board}/cards/{card}/move'
 */
        moveForm.post = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: move.url(args, options),
            method: 'post',
        })
    
    move.form = moveForm
const cards = {
    index: Object.assign(index, index),
store: Object.assign(store, store),
reorder: Object.assign(reorder, reorder),
update: Object.assign(update, update),
destroy: Object.assign(destroy, destroy),
move: Object.assign(move, move),
checklists: Object.assign(checklists, checklists),
task: Object.assign(task, task),
}

export default cards