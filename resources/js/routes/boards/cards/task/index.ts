import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Cards\TaskFieldsController::update
 * @see app/Http/Controllers/Cards/TaskFieldsController.php:20
 * @route '/boards/{board}/cards/{card}/task'
 */
export const update = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

update.definition = {
    methods: ["patch"],
    url: '/boards/{board}/cards/{card}/task',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\Cards\TaskFieldsController::update
 * @see app/Http/Controllers/Cards/TaskFieldsController.php:20
 * @route '/boards/{board}/cards/{card}/task'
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
* @see \App\Http\Controllers\Cards\TaskFieldsController::update
 * @see app/Http/Controllers/Cards/TaskFieldsController.php:20
 * @route '/boards/{board}/cards/{card}/task'
 */
update.patch = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\Cards\TaskFieldsController::update
 * @see app/Http/Controllers/Cards/TaskFieldsController.php:20
 * @route '/boards/{board}/cards/{card}/task'
 */
    const updateForm = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PATCH',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Cards\TaskFieldsController::update
 * @see app/Http/Controllers/Cards/TaskFieldsController.php:20
 * @route '/boards/{board}/cards/{card}/task'
 */
        updateForm.patch = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PATCH',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update.form = updateForm
/**
* @see \App\Http\Controllers\Cards\TaskFieldsController::start
 * @see app/Http/Controllers/Cards/TaskFieldsController.php:53
 * @route '/boards/{board}/cards/{card}/task/start'
 */
export const start = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: start.url(args, options),
    method: 'post',
})

start.definition = {
    methods: ["post"],
    url: '/boards/{board}/cards/{card}/task/start',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Cards\TaskFieldsController::start
 * @see app/Http/Controllers/Cards/TaskFieldsController.php:53
 * @route '/boards/{board}/cards/{card}/task/start'
 */
start.url = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions) => {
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

    return start.definition.url
            .replace('{board}', parsedArgs.board.toString())
            .replace('{card}', parsedArgs.card.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cards\TaskFieldsController::start
 * @see app/Http/Controllers/Cards/TaskFieldsController.php:53
 * @route '/boards/{board}/cards/{card}/task/start'
 */
start.post = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: start.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Cards\TaskFieldsController::start
 * @see app/Http/Controllers/Cards/TaskFieldsController.php:53
 * @route '/boards/{board}/cards/{card}/task/start'
 */
    const startForm = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: start.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Cards\TaskFieldsController::start
 * @see app/Http/Controllers/Cards/TaskFieldsController.php:53
 * @route '/boards/{board}/cards/{card}/task/start'
 */
        startForm.post = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: start.url(args, options),
            method: 'post',
        })
    
    start.form = startForm
/**
* @see \App\Http\Controllers\Cards\TaskFieldsController::stop
 * @see app/Http/Controllers/Cards/TaskFieldsController.php:73
 * @route '/boards/{board}/cards/{card}/task/stop'
 */
export const stop = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: stop.url(args, options),
    method: 'post',
})

stop.definition = {
    methods: ["post"],
    url: '/boards/{board}/cards/{card}/task/stop',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Cards\TaskFieldsController::stop
 * @see app/Http/Controllers/Cards/TaskFieldsController.php:73
 * @route '/boards/{board}/cards/{card}/task/stop'
 */
stop.url = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions) => {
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

    return stop.definition.url
            .replace('{board}', parsedArgs.board.toString())
            .replace('{card}', parsedArgs.card.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cards\TaskFieldsController::stop
 * @see app/Http/Controllers/Cards/TaskFieldsController.php:73
 * @route '/boards/{board}/cards/{card}/task/stop'
 */
stop.post = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: stop.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Cards\TaskFieldsController::stop
 * @see app/Http/Controllers/Cards/TaskFieldsController.php:73
 * @route '/boards/{board}/cards/{card}/task/stop'
 */
    const stopForm = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: stop.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Cards\TaskFieldsController::stop
 * @see app/Http/Controllers/Cards/TaskFieldsController.php:73
 * @route '/boards/{board}/cards/{card}/task/stop'
 */
        stopForm.post = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: stop.url(args, options),
            method: 'post',
        })
    
    stop.form = stopForm
/**
* @see \App\Http\Controllers\Cards\TaskFieldsController::close
 * @see app/Http/Controllers/Cards/TaskFieldsController.php:92
 * @route '/boards/{board}/cards/{card}/task/close'
 */
export const close = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: close.url(args, options),
    method: 'post',
})

close.definition = {
    methods: ["post"],
    url: '/boards/{board}/cards/{card}/task/close',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Cards\TaskFieldsController::close
 * @see app/Http/Controllers/Cards/TaskFieldsController.php:92
 * @route '/boards/{board}/cards/{card}/task/close'
 */
close.url = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions) => {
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

    return close.definition.url
            .replace('{board}', parsedArgs.board.toString())
            .replace('{card}', parsedArgs.card.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Cards\TaskFieldsController::close
 * @see app/Http/Controllers/Cards/TaskFieldsController.php:92
 * @route '/boards/{board}/cards/{card}/task/close'
 */
close.post = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: close.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Cards\TaskFieldsController::close
 * @see app/Http/Controllers/Cards/TaskFieldsController.php:92
 * @route '/boards/{board}/cards/{card}/task/close'
 */
    const closeForm = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: close.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Cards\TaskFieldsController::close
 * @see app/Http/Controllers/Cards/TaskFieldsController.php:92
 * @route '/boards/{board}/cards/{card}/task/close'
 */
        closeForm.post = (args: { board: number | { id: number }, card: number | { id: number } } | [board: number | { id: number }, card: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: close.url(args, options),
            method: 'post',
        })
    
    close.form = closeForm
const task = {
    update: Object.assign(update, update),
start: Object.assign(start, start),
stop: Object.assign(stop, stop),
close: Object.assign(close, close),
}

export default task