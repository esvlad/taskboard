import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\DashboardController::index
 * @see app/Http/Controllers/DashboardController.php:20
 * @route '/panel'
 */
const indexfc281efe9b3109603fafd82c703ad3f9 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexfc281efe9b3109603fafd82c703ad3f9.url(options),
    method: 'get',
})

indexfc281efe9b3109603fafd82c703ad3f9.definition = {
    methods: ["get","head"],
    url: '/panel',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DashboardController::index
 * @see app/Http/Controllers/DashboardController.php:20
 * @route '/panel'
 */
indexfc281efe9b3109603fafd82c703ad3f9.url = (options?: RouteQueryOptions) => {
    return indexfc281efe9b3109603fafd82c703ad3f9.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DashboardController::index
 * @see app/Http/Controllers/DashboardController.php:20
 * @route '/panel'
 */
indexfc281efe9b3109603fafd82c703ad3f9.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: indexfc281efe9b3109603fafd82c703ad3f9.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DashboardController::index
 * @see app/Http/Controllers/DashboardController.php:20
 * @route '/panel'
 */
indexfc281efe9b3109603fafd82c703ad3f9.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: indexfc281efe9b3109603fafd82c703ad3f9.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DashboardController::index
 * @see app/Http/Controllers/DashboardController.php:20
 * @route '/panel'
 */
    const indexfc281efe9b3109603fafd82c703ad3f9Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: indexfc281efe9b3109603fafd82c703ad3f9.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DashboardController::index
 * @see app/Http/Controllers/DashboardController.php:20
 * @route '/panel'
 */
        indexfc281efe9b3109603fafd82c703ad3f9Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: indexfc281efe9b3109603fafd82c703ad3f9.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DashboardController::index
 * @see app/Http/Controllers/DashboardController.php:20
 * @route '/panel'
 */
        indexfc281efe9b3109603fafd82c703ad3f9Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: indexfc281efe9b3109603fafd82c703ad3f9.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    indexfc281efe9b3109603fafd82c703ad3f9.form = indexfc281efe9b3109603fafd82c703ad3f9Form
    /**
* @see \App\Http\Controllers\DashboardController::index
 * @see app/Http/Controllers/DashboardController.php:20
 * @route '/dashboard'
 */
const index42a740574ecbfbac32f8cc353fc32db9 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index42a740574ecbfbac32f8cc353fc32db9.url(options),
    method: 'get',
})

index42a740574ecbfbac32f8cc353fc32db9.definition = {
    methods: ["get","head"],
    url: '/dashboard',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DashboardController::index
 * @see app/Http/Controllers/DashboardController.php:20
 * @route '/dashboard'
 */
index42a740574ecbfbac32f8cc353fc32db9.url = (options?: RouteQueryOptions) => {
    return index42a740574ecbfbac32f8cc353fc32db9.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DashboardController::index
 * @see app/Http/Controllers/DashboardController.php:20
 * @route '/dashboard'
 */
index42a740574ecbfbac32f8cc353fc32db9.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index42a740574ecbfbac32f8cc353fc32db9.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DashboardController::index
 * @see app/Http/Controllers/DashboardController.php:20
 * @route '/dashboard'
 */
index42a740574ecbfbac32f8cc353fc32db9.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index42a740574ecbfbac32f8cc353fc32db9.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DashboardController::index
 * @see app/Http/Controllers/DashboardController.php:20
 * @route '/dashboard'
 */
    const index42a740574ecbfbac32f8cc353fc32db9Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index42a740574ecbfbac32f8cc353fc32db9.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DashboardController::index
 * @see app/Http/Controllers/DashboardController.php:20
 * @route '/dashboard'
 */
        index42a740574ecbfbac32f8cc353fc32db9Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index42a740574ecbfbac32f8cc353fc32db9.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DashboardController::index
 * @see app/Http/Controllers/DashboardController.php:20
 * @route '/dashboard'
 */
        index42a740574ecbfbac32f8cc353fc32db9Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index42a740574ecbfbac32f8cc353fc32db9.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index42a740574ecbfbac32f8cc353fc32db9.form = index42a740574ecbfbac32f8cc353fc32db9Form

/**
* Multiple routes resolve to \App\Http\Controllers\DashboardController::index, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `index['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
export const index = {
    '/panel': indexfc281efe9b3109603fafd82c703ad3f9,
    '/dashboard': index42a740574ecbfbac32f8cc353fc32db9,
}

const DashboardController = { index }

export default DashboardController