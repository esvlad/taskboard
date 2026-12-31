import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::update
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:151
 * @route '/projects/{project}/files/folders/{folder}/permissions'
 */
export const update = (args: { project: number | { id: number }, folder: number | { id: number } } | [project: number | { id: number }, folder: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/projects/{project}/files/folders/{folder}/permissions',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::update
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:151
 * @route '/projects/{project}/files/folders/{folder}/permissions'
 */
update.url = (args: { project: number | { id: number }, folder: number | { id: number } } | [project: number | { id: number }, folder: number | { id: number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    project: args[0],
                    folder: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        project: typeof args.project === 'object'
                ? args.project.id
                : args.project,
                                folder: typeof args.folder === 'object'
                ? args.folder.id
                : args.folder,
                }

    return update.definition.url
            .replace('{project}', parsedArgs.project.toString())
            .replace('{folder}', parsedArgs.folder.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::update
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:151
 * @route '/projects/{project}/files/folders/{folder}/permissions'
 */
update.put = (args: { project: number | { id: number }, folder: number | { id: number } } | [project: number | { id: number }, folder: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::update
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:151
 * @route '/projects/{project}/files/folders/{folder}/permissions'
 */
    const updateForm = (args: { project: number | { id: number }, folder: number | { id: number } } | [project: number | { id: number }, folder: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::update
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:151
 * @route '/projects/{project}/files/folders/{folder}/permissions'
 */
        updateForm.put = (args: { project: number | { id: number }, folder: number | { id: number } } | [project: number | { id: number }, folder: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update.form = updateForm
const permissions = {
    update: Object.assign(update, update),
}

export default permissions