import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
import items from './items'
/**
* @see \App\Http\Controllers\Cards\Checklists\ChecklistController::store
 * @see app/Http/Controllers/Cards/Checklists/ChecklistController.php:19
 * @route '/boards/{board}/cards/{card}/checklists'
 */
export const store = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/boards/{board}/cards/{card}/checklists',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Cards\Checklists\ChecklistController::store
 * @see app/Http/Controllers/Cards/Checklists/ChecklistController.php:19
 * @route '/boards/{board}/cards/{card}/checklists'
 */
store.url = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions) => {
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

    return store.definition.url
            .replace('{board}', parsedArgs.board.toString())
            .replace('{card}', parsedArgs.card.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cards\Checklists\ChecklistController::store
 * @see app/Http/Controllers/Cards/Checklists/ChecklistController.php:19
 * @route '/boards/{board}/cards/{card}/checklists'
 */
store.post = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Cards\Checklists\ChecklistController::store
 * @see app/Http/Controllers/Cards/Checklists/ChecklistController.php:19
 * @route '/boards/{board}/cards/{card}/checklists'
 */
    const storeForm = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Cards\Checklists\ChecklistController::store
 * @see app/Http/Controllers/Cards/Checklists/ChecklistController.php:19
 * @route '/boards/{board}/cards/{card}/checklists'
 */
        storeForm.post = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(args, options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Cards\Checklists\ChecklistController::update
 * @see app/Http/Controllers/Cards/Checklists/ChecklistController.php:35
 * @route '/boards/{board}/cards/{card}/checklists/{checklist}'
 */
export const update = (args: { board: number | { id: number }, card: number | { id: number }, checklist: number | { id: number } } | [board: number | { id: number }, card: number | { id: number }, checklist: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/boards/{board}/cards/{card}/checklists/{checklist}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Cards\Checklists\ChecklistController::update
 * @see app/Http/Controllers/Cards/Checklists/ChecklistController.php:35
 * @route '/boards/{board}/cards/{card}/checklists/{checklist}'
 */
update.url = (args: { board: number | { id: number }, card: number | { id: number }, checklist: number | { id: number } } | [board: number | { id: number }, card: number | { id: number }, checklist: number | { id: number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    board: args[0],
                    card: args[1],
                    checklist: args[2],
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
                                checklist: typeof args.checklist === 'object'
                ? args.checklist.id
                : args.checklist,
                }

    return update.definition.url
            .replace('{board}', parsedArgs.board.toString())
            .replace('{card}', parsedArgs.card.toString())
            .replace('{checklist}', parsedArgs.checklist.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cards\Checklists\ChecklistController::update
 * @see app/Http/Controllers/Cards/Checklists/ChecklistController.php:35
 * @route '/boards/{board}/cards/{card}/checklists/{checklist}'
 */
update.put = (args: { board: number | { id: number }, card: number | { id: number }, checklist: number | { id: number } } | [board: number | { id: number }, card: number | { id: number }, checklist: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Cards\Checklists\ChecklistController::update
 * @see app/Http/Controllers/Cards/Checklists/ChecklistController.php:35
 * @route '/boards/{board}/cards/{card}/checklists/{checklist}'
 */
    const updateForm = (args: { board: number | { id: number }, card: number | { id: number }, checklist: number | { id: number } } | [board: number | { id: number }, card: number | { id: number }, checklist: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Cards\Checklists\ChecklistController::update
 * @see app/Http/Controllers/Cards/Checklists/ChecklistController.php:35
 * @route '/boards/{board}/cards/{card}/checklists/{checklist}'
 */
        updateForm.put = (args: { board: number | { id: number }, card: number | { id: number }, checklist: number | { id: number } } | [board: number | { id: number }, card: number | { id: number }, checklist: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \App\Http\Controllers\Cards\Checklists\ChecklistController::destroy
 * @see app/Http/Controllers/Cards/Checklists/ChecklistController.php:47
 * @route '/boards/{board}/cards/{card}/checklists/{checklist}'
 */
export const destroy = (args: { board: number | { id: number }, card: number | { id: number }, checklist: number | { id: number } } | [board: number | { id: number }, card: number | { id: number }, checklist: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/boards/{board}/cards/{card}/checklists/{checklist}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Cards\Checklists\ChecklistController::destroy
 * @see app/Http/Controllers/Cards/Checklists/ChecklistController.php:47
 * @route '/boards/{board}/cards/{card}/checklists/{checklist}'
 */
destroy.url = (args: { board: number | { id: number }, card: number | { id: number }, checklist: number | { id: number } } | [board: number | { id: number }, card: number | { id: number }, checklist: number | { id: number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    board: args[0],
                    card: args[1],
                    checklist: args[2],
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
                                checklist: typeof args.checklist === 'object'
                ? args.checklist.id
                : args.checklist,
                }

    return destroy.definition.url
            .replace('{board}', parsedArgs.board.toString())
            .replace('{card}', parsedArgs.card.toString())
            .replace('{checklist}', parsedArgs.checklist.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cards\Checklists\ChecklistController::destroy
 * @see app/Http/Controllers/Cards/Checklists/ChecklistController.php:47
 * @route '/boards/{board}/cards/{card}/checklists/{checklist}'
 */
destroy.delete = (args: { board: number | { id: number }, card: number | { id: number }, checklist: number | { id: number } } | [board: number | { id: number }, card: number | { id: number }, checklist: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Cards\Checklists\ChecklistController::destroy
 * @see app/Http/Controllers/Cards/Checklists/ChecklistController.php:47
 * @route '/boards/{board}/cards/{card}/checklists/{checklist}'
 */
    const destroyForm = (args: { board: number | { id: number }, card: number | { id: number }, checklist: number | { id: number } } | [board: number | { id: number }, card: number | { id: number }, checklist: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Cards\Checklists\ChecklistController::destroy
 * @see app/Http/Controllers/Cards/Checklists/ChecklistController.php:47
 * @route '/boards/{board}/cards/{card}/checklists/{checklist}'
 */
        destroyForm.delete = (args: { board: number | { id: number }, card: number | { id: number }, checklist: number | { id: number } } | [board: number | { id: number }, card: number | { id: number }, checklist: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
const checklists = {
    store: Object.assign(store, store),
update: Object.assign(update, update),
destroy: Object.assign(destroy, destroy),
items: Object.assign(items, items),
}

export default checklists