import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Profile\ProfileController::update
 * @see app/Http/Controllers/Profile/ProfileController.php:55
 * @route '/profile/login'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/profile/login',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Profile\ProfileController::update
 * @see app/Http/Controllers/Profile/ProfileController.php:55
 * @route '/profile/login'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Profile\ProfileController::update
 * @see app/Http/Controllers/Profile/ProfileController.php:55
 * @route '/profile/login'
 */
update.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Profile\ProfileController::update
 * @see app/Http/Controllers/Profile/ProfileController.php:55
 * @route '/profile/login'
 */
    const updateForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url({
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Profile\ProfileController::update
 * @see app/Http/Controllers/Profile/ProfileController.php:55
 * @route '/profile/login'
 */
        updateForm.put = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update.form = updateForm
const login = {
    update: Object.assign(update, update),
}

export default login