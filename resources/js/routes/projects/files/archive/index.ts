import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Projects\Files\ArchiveController::index
 * @see app/Http/Controllers/Projects/Files/ArchiveController.php:18
 * @route '/projects/{project}/files/archive'
 */
export const index = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/projects/{project}/files/archive',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Projects\Files\ArchiveController::index
 * @see app/Http/Controllers/Projects/Files/ArchiveController.php:18
 * @route '/projects/{project}/files/archive'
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
* @see \App\Http\Controllers\Projects\Files\ArchiveController::index
 * @see app/Http/Controllers/Projects/Files/ArchiveController.php:18
 * @route '/projects/{project}/files/archive'
 */
index.get = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Projects\Files\ArchiveController::index
 * @see app/Http/Controllers/Projects/Files/ArchiveController.php:18
 * @route '/projects/{project}/files/archive'
 */
index.head = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Projects\Files\ArchiveController::index
 * @see app/Http/Controllers/Projects/Files/ArchiveController.php:18
 * @route '/projects/{project}/files/archive'
 */
    const indexForm = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Projects\Files\ArchiveController::index
 * @see app/Http/Controllers/Projects/Files/ArchiveController.php:18
 * @route '/projects/{project}/files/archive'
 */
        indexForm.get = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Projects\Files\ArchiveController::index
 * @see app/Http/Controllers/Projects/Files/ArchiveController.php:18
 * @route '/projects/{project}/files/archive'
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
* @see \App\Http\Controllers\Projects\Files\ArchiveController::restore
 * @see app/Http/Controllers/Projects/Files/ArchiveController.php:57
 * @route '/projects/{project}/files/archive/{file}/restore'
 */
export const restore = (args: { project: number | { id: number }, file: string | number } | [project: number | { id: number }, file: string | number ], options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: restore.url(args, options),
    method: 'patch',
})

restore.definition = {
    methods: ["patch"],
    url: '/projects/{project}/files/archive/{file}/restore',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\Projects\Files\ArchiveController::restore
 * @see app/Http/Controllers/Projects/Files/ArchiveController.php:57
 * @route '/projects/{project}/files/archive/{file}/restore'
 */
restore.url = (args: { project: number | { id: number }, file: string | number } | [project: number | { id: number }, file: string | number ], options?: RouteQueryOptions) => {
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
                                file: args.file,
                }

    return restore.definition.url
            .replace('{project}', parsedArgs.project.toString())
            .replace('{file}', parsedArgs.file.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Projects\Files\ArchiveController::restore
 * @see app/Http/Controllers/Projects/Files/ArchiveController.php:57
 * @route '/projects/{project}/files/archive/{file}/restore'
 */
restore.patch = (args: { project: number | { id: number }, file: string | number } | [project: number | { id: number }, file: string | number ], options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: restore.url(args, options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\Projects\Files\ArchiveController::restore
 * @see app/Http/Controllers/Projects/Files/ArchiveController.php:57
 * @route '/projects/{project}/files/archive/{file}/restore'
 */
    const restoreForm = (args: { project: number | { id: number }, file: string | number } | [project: number | { id: number }, file: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: restore.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PATCH',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Projects\Files\ArchiveController::restore
 * @see app/Http/Controllers/Projects/Files/ArchiveController.php:57
 * @route '/projects/{project}/files/archive/{file}/restore'
 */
        restoreForm.patch = (args: { project: number | { id: number }, file: string | number } | [project: number | { id: number }, file: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: restore.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PATCH',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    restore.form = restoreForm
const archive = {
    index: Object.assign(index, index),
restore: Object.assign(restore, restore),
}

export default archive