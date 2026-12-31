import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::destroy
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:242
 * @route '/projects/{project}/files/{file}'
 */
export const destroy = (args: { project: number | { id: number }, file: number | { id: number } } | [project: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/projects/{project}/files/{file}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::destroy
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:242
 * @route '/projects/{project}/files/{file}'
 */
destroy.url = (args: { project: number | { id: number }, file: number | { id: number } } | [project: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions) => {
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
                                file: typeof args.file === 'object'
                ? args.file.id
                : args.file,
                }

    return destroy.definition.url
            .replace('{project}', parsedArgs.project.toString())
            .replace('{file}', parsedArgs.file.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::destroy
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:242
 * @route '/projects/{project}/files/{file}'
 */
destroy.delete = (args: { project: number | { id: number }, file: number | { id: number } } | [project: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::destroy
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:242
 * @route '/projects/{project}/files/{file}'
 */
    const destroyForm = (args: { project: number | { id: number }, file: number | { id: number } } | [project: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::destroy
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:242
 * @route '/projects/{project}/files/{file}'
 */
        destroyForm.delete = (args: { project: number | { id: number }, file: number | { id: number } } | [project: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
const files = {
    destroy: Object.assign(destroy, destroy),
}

export default files