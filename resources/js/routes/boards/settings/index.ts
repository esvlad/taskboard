import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Boards\SettingsController::edit
 * @see app/Http/Controllers/Boards/SettingsController.php:16
 * @route '/boards/{board}/settings'
 */
export const edit = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/boards/{board}/settings',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Boards\SettingsController::edit
 * @see app/Http/Controllers/Boards/SettingsController.php:16
 * @route '/boards/{board}/settings'
 */
edit.url = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return edit.definition.url
            .replace('{board}', parsedArgs.board.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Boards\SettingsController::edit
 * @see app/Http/Controllers/Boards/SettingsController.php:16
 * @route '/boards/{board}/settings'
 */
edit.get = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Boards\SettingsController::edit
 * @see app/Http/Controllers/Boards/SettingsController.php:16
 * @route '/boards/{board}/settings'
 */
edit.head = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Boards\SettingsController::edit
 * @see app/Http/Controllers/Boards/SettingsController.php:16
 * @route '/boards/{board}/settings'
 */
    const editForm = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Boards\SettingsController::edit
 * @see app/Http/Controllers/Boards/SettingsController.php:16
 * @route '/boards/{board}/settings'
 */
        editForm.get = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Boards\SettingsController::edit
 * @see app/Http/Controllers/Boards/SettingsController.php:16
 * @route '/boards/{board}/settings'
 */
        editForm.head = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    edit.form = editForm
/**
* @see \App\Http\Controllers\Boards\SettingsController::update
 * @see app/Http/Controllers/Boards/SettingsController.php:36
 * @route '/boards/{board}/settings'
 */
export const update = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/boards/{board}/settings',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Boards\SettingsController::update
 * @see app/Http/Controllers/Boards/SettingsController.php:36
 * @route '/boards/{board}/settings'
 */
update.url = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return update.definition.url
            .replace('{board}', parsedArgs.board.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Boards\SettingsController::update
 * @see app/Http/Controllers/Boards/SettingsController.php:36
 * @route '/boards/{board}/settings'
 */
update.put = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Boards\SettingsController::update
 * @see app/Http/Controllers/Boards/SettingsController.php:36
 * @route '/boards/{board}/settings'
 */
    const updateForm = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Boards\SettingsController::update
 * @see app/Http/Controllers/Boards/SettingsController.php:36
 * @route '/boards/{board}/settings'
 */
        updateForm.put = (args: { board: number | { id: number } } | [board: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update.form = updateForm
const settings = {
    edit: Object.assign(edit, edit),
update: Object.assign(update, update),
}

export default settings