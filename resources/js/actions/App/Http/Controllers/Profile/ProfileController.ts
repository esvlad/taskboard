import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Profile\ProfileController::edit
 * @see app/Http/Controllers/Profile/ProfileController.php:18
 * @route '/profile'
 */
export const edit = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/profile',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Profile\ProfileController::edit
 * @see app/Http/Controllers/Profile/ProfileController.php:18
 * @route '/profile'
 */
edit.url = (options?: RouteQueryOptions) => {
    return edit.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Profile\ProfileController::edit
 * @see app/Http/Controllers/Profile/ProfileController.php:18
 * @route '/profile'
 */
edit.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Profile\ProfileController::edit
 * @see app/Http/Controllers/Profile/ProfileController.php:18
 * @route '/profile'
 */
edit.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Profile\ProfileController::edit
 * @see app/Http/Controllers/Profile/ProfileController.php:18
 * @route '/profile'
 */
    const editForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Profile\ProfileController::edit
 * @see app/Http/Controllers/Profile/ProfileController.php:18
 * @route '/profile'
 */
        editForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Profile\ProfileController::edit
 * @see app/Http/Controllers/Profile/ProfileController.php:18
 * @route '/profile'
 */
        editForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    edit.form = editForm
/**
* @see \App\Http\Controllers\Profile\ProfileController::update
 * @see app/Http/Controllers/Profile/ProfileController.php:40
 * @route '/profile'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/profile',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Profile\ProfileController::update
 * @see app/Http/Controllers/Profile/ProfileController.php:40
 * @route '/profile'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Profile\ProfileController::update
 * @see app/Http/Controllers/Profile/ProfileController.php:40
 * @route '/profile'
 */
update.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Profile\ProfileController::update
 * @see app/Http/Controllers/Profile/ProfileController.php:40
 * @route '/profile'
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
 * @see app/Http/Controllers/Profile/ProfileController.php:40
 * @route '/profile'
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
/**
* @see \App\Http\Controllers\Profile\ProfileController::updateLogin
 * @see app/Http/Controllers/Profile/ProfileController.php:55
 * @route '/profile/login'
 */
export const updateLogin = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateLogin.url(options),
    method: 'put',
})

updateLogin.definition = {
    methods: ["put"],
    url: '/profile/login',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Profile\ProfileController::updateLogin
 * @see app/Http/Controllers/Profile/ProfileController.php:55
 * @route '/profile/login'
 */
updateLogin.url = (options?: RouteQueryOptions) => {
    return updateLogin.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Profile\ProfileController::updateLogin
 * @see app/Http/Controllers/Profile/ProfileController.php:55
 * @route '/profile/login'
 */
updateLogin.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateLogin.url(options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Profile\ProfileController::updateLogin
 * @see app/Http/Controllers/Profile/ProfileController.php:55
 * @route '/profile/login'
 */
    const updateLoginForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateLogin.url({
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Profile\ProfileController::updateLogin
 * @see app/Http/Controllers/Profile/ProfileController.php:55
 * @route '/profile/login'
 */
        updateLoginForm.put = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateLogin.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updateLogin.form = updateLoginForm
/**
* @see \App\Http\Controllers\Profile\ProfileController::updatePassword
 * @see app/Http/Controllers/Profile/ProfileController.php:67
 * @route '/profile/password'
 */
export const updatePassword = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updatePassword.url(options),
    method: 'put',
})

updatePassword.definition = {
    methods: ["put"],
    url: '/profile/password',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Profile\ProfileController::updatePassword
 * @see app/Http/Controllers/Profile/ProfileController.php:67
 * @route '/profile/password'
 */
updatePassword.url = (options?: RouteQueryOptions) => {
    return updatePassword.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Profile\ProfileController::updatePassword
 * @see app/Http/Controllers/Profile/ProfileController.php:67
 * @route '/profile/password'
 */
updatePassword.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updatePassword.url(options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Profile\ProfileController::updatePassword
 * @see app/Http/Controllers/Profile/ProfileController.php:67
 * @route '/profile/password'
 */
    const updatePasswordForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updatePassword.url({
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Profile\ProfileController::updatePassword
 * @see app/Http/Controllers/Profile/ProfileController.php:67
 * @route '/profile/password'
 */
        updatePasswordForm.put = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updatePassword.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updatePassword.form = updatePasswordForm
const ProfileController = { edit, update, updateLogin, updatePassword }

export default ProfileController