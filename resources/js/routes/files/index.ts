import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\Files\FileController::store
 * @see app/Http/Controllers/Files/FileController.php:31
 * @route '/files'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/files',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Files\FileController::store
 * @see app/Http/Controllers/Files/FileController.php:31
 * @route '/files'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Files\FileController::store
 * @see app/Http/Controllers/Files/FileController.php:31
 * @route '/files'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Files\FileController::store
 * @see app/Http/Controllers/Files/FileController.php:31
 * @route '/files'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Files\FileController::store
 * @see app/Http/Controllers/Files/FileController.php:31
 * @route '/files'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
const files = {
    store: Object.assign(store, store),
}

export default files