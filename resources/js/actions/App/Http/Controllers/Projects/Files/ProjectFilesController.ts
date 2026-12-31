import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::index
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:32
 * @route '/projects/{project}/files'
 */
export const index = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/projects/{project}/files',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::index
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:32
 * @route '/projects/{project}/files'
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
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::index
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:32
 * @route '/projects/{project}/files'
 */
index.get = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::index
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:32
 * @route '/projects/{project}/files'
 */
index.head = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::index
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:32
 * @route '/projects/{project}/files'
 */
    const indexForm = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::index
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:32
 * @route '/projects/{project}/files'
 */
        indexForm.get = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::index
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:32
 * @route '/projects/{project}/files'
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
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::storeFolder
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:114
 * @route '/projects/{project}/files/folders'
 */
export const storeFolder = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeFolder.url(args, options),
    method: 'post',
})

storeFolder.definition = {
    methods: ["post"],
    url: '/projects/{project}/files/folders',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::storeFolder
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:114
 * @route '/projects/{project}/files/folders'
 */
storeFolder.url = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return storeFolder.definition.url
            .replace('{project}', parsedArgs.project.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::storeFolder
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:114
 * @route '/projects/{project}/files/folders'
 */
storeFolder.post = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeFolder.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::storeFolder
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:114
 * @route '/projects/{project}/files/folders'
 */
    const storeFolderForm = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storeFolder.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::storeFolder
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:114
 * @route '/projects/{project}/files/folders'
 */
        storeFolderForm.post = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storeFolder.url(args, options),
            method: 'post',
        })
    
    storeFolder.form = storeFolderForm
/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::updateFolder
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:140
 * @route '/projects/{project}/files/folders/{folder}'
 */
export const updateFolder = (args: { project: number | { id: number }, folder: number | { id: number } } | [project: number | { id: number }, folder: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateFolder.url(args, options),
    method: 'put',
})

updateFolder.definition = {
    methods: ["put"],
    url: '/projects/{project}/files/folders/{folder}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::updateFolder
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:140
 * @route '/projects/{project}/files/folders/{folder}'
 */
updateFolder.url = (args: { project: number | { id: number }, folder: number | { id: number } } | [project: number | { id: number }, folder: number | { id: number } ], options?: RouteQueryOptions) => {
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

    return updateFolder.definition.url
            .replace('{project}', parsedArgs.project.toString())
            .replace('{folder}', parsedArgs.folder.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::updateFolder
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:140
 * @route '/projects/{project}/files/folders/{folder}'
 */
updateFolder.put = (args: { project: number | { id: number }, folder: number | { id: number } } | [project: number | { id: number }, folder: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateFolder.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::updateFolder
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:140
 * @route '/projects/{project}/files/folders/{folder}'
 */
    const updateFolderForm = (args: { project: number | { id: number }, folder: number | { id: number } } | [project: number | { id: number }, folder: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateFolder.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::updateFolder
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:140
 * @route '/projects/{project}/files/folders/{folder}'
 */
        updateFolderForm.put = (args: { project: number | { id: number }, folder: number | { id: number } } | [project: number | { id: number }, folder: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateFolder.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updateFolder.form = updateFolderForm
/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::updateFolderPermissions
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:151
 * @route '/projects/{project}/files/folders/{folder}/permissions'
 */
export const updateFolderPermissions = (args: { project: number | { id: number }, folder: number | { id: number } } | [project: number | { id: number }, folder: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateFolderPermissions.url(args, options),
    method: 'put',
})

updateFolderPermissions.definition = {
    methods: ["put"],
    url: '/projects/{project}/files/folders/{folder}/permissions',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::updateFolderPermissions
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:151
 * @route '/projects/{project}/files/folders/{folder}/permissions'
 */
updateFolderPermissions.url = (args: { project: number | { id: number }, folder: number | { id: number } } | [project: number | { id: number }, folder: number | { id: number } ], options?: RouteQueryOptions) => {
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

    return updateFolderPermissions.definition.url
            .replace('{project}', parsedArgs.project.toString())
            .replace('{folder}', parsedArgs.folder.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::updateFolderPermissions
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:151
 * @route '/projects/{project}/files/folders/{folder}/permissions'
 */
updateFolderPermissions.put = (args: { project: number | { id: number }, folder: number | { id: number } } | [project: number | { id: number }, folder: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateFolderPermissions.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::updateFolderPermissions
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:151
 * @route '/projects/{project}/files/folders/{folder}/permissions'
 */
    const updateFolderPermissionsForm = (args: { project: number | { id: number }, folder: number | { id: number } } | [project: number | { id: number }, folder: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateFolderPermissions.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::updateFolderPermissions
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:151
 * @route '/projects/{project}/files/folders/{folder}/permissions'
 */
        updateFolderPermissionsForm.put = (args: { project: number | { id: number }, folder: number | { id: number } } | [project: number | { id: number }, folder: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateFolderPermissions.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updateFolderPermissions.form = updateFolderPermissionsForm
/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::upload
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:184
 * @route '/projects/{project}/files/upload'
 */
export const upload = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: upload.url(args, options),
    method: 'post',
})

upload.definition = {
    methods: ["post"],
    url: '/projects/{project}/files/upload',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::upload
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:184
 * @route '/projects/{project}/files/upload'
 */
upload.url = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return upload.definition.url
            .replace('{project}', parsedArgs.project.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::upload
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:184
 * @route '/projects/{project}/files/upload'
 */
upload.post = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: upload.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::upload
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:184
 * @route '/projects/{project}/files/upload'
 */
    const uploadForm = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: upload.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::upload
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:184
 * @route '/projects/{project}/files/upload'
 */
        uploadForm.post = (args: { project: number | { id: number } } | [project: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: upload.url(args, options),
            method: 'post',
        })
    
    upload.form = uploadForm
/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::storeDeletionRequest
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:198
 * @route '/projects/{project}/files/{file}/deletion-request'
 */
export const storeDeletionRequest = (args: { project: number | { id: number }, file: number | { id: number } } | [project: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeDeletionRequest.url(args, options),
    method: 'post',
})

storeDeletionRequest.definition = {
    methods: ["post"],
    url: '/projects/{project}/files/{file}/deletion-request',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::storeDeletionRequest
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:198
 * @route '/projects/{project}/files/{file}/deletion-request'
 */
storeDeletionRequest.url = (args: { project: number | { id: number }, file: number | { id: number } } | [project: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions) => {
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

    return storeDeletionRequest.definition.url
            .replace('{project}', parsedArgs.project.toString())
            .replace('{file}', parsedArgs.file.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::storeDeletionRequest
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:198
 * @route '/projects/{project}/files/{file}/deletion-request'
 */
storeDeletionRequest.post = (args: { project: number | { id: number }, file: number | { id: number } } | [project: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeDeletionRequest.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::storeDeletionRequest
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:198
 * @route '/projects/{project}/files/{file}/deletion-request'
 */
    const storeDeletionRequestForm = (args: { project: number | { id: number }, file: number | { id: number } } | [project: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storeDeletionRequest.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::storeDeletionRequest
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:198
 * @route '/projects/{project}/files/{file}/deletion-request'
 */
        storeDeletionRequestForm.post = (args: { project: number | { id: number }, file: number | { id: number } } | [project: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storeDeletionRequest.url(args, options),
            method: 'post',
        })
    
    storeDeletionRequest.form = storeDeletionRequestForm
/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::updateDeletionRequest
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:217
 * @route '/projects/{project}/files/deletion-requests/{deletionRequest}'
 */
export const updateDeletionRequest = (args: { project: number | { id: number }, deletionRequest: number | { id: number } } | [project: number | { id: number }, deletionRequest: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateDeletionRequest.url(args, options),
    method: 'patch',
})

updateDeletionRequest.definition = {
    methods: ["patch"],
    url: '/projects/{project}/files/deletion-requests/{deletionRequest}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::updateDeletionRequest
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:217
 * @route '/projects/{project}/files/deletion-requests/{deletionRequest}'
 */
updateDeletionRequest.url = (args: { project: number | { id: number }, deletionRequest: number | { id: number } } | [project: number | { id: number }, deletionRequest: number | { id: number } ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    project: args[0],
                    deletionRequest: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        project: typeof args.project === 'object'
                ? args.project.id
                : args.project,
                                deletionRequest: typeof args.deletionRequest === 'object'
                ? args.deletionRequest.id
                : args.deletionRequest,
                }

    return updateDeletionRequest.definition.url
            .replace('{project}', parsedArgs.project.toString())
            .replace('{deletionRequest}', parsedArgs.deletionRequest.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::updateDeletionRequest
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:217
 * @route '/projects/{project}/files/deletion-requests/{deletionRequest}'
 */
updateDeletionRequest.patch = (args: { project: number | { id: number }, deletionRequest: number | { id: number } } | [project: number | { id: number }, deletionRequest: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateDeletionRequest.url(args, options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::updateDeletionRequest
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:217
 * @route '/projects/{project}/files/deletion-requests/{deletionRequest}'
 */
    const updateDeletionRequestForm = (args: { project: number | { id: number }, deletionRequest: number | { id: number } } | [project: number | { id: number }, deletionRequest: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateDeletionRequest.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PATCH',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::updateDeletionRequest
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:217
 * @route '/projects/{project}/files/deletion-requests/{deletionRequest}'
 */
        updateDeletionRequestForm.patch = (args: { project: number | { id: number }, deletionRequest: number | { id: number } } | [project: number | { id: number }, deletionRequest: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateDeletionRequest.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PATCH',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updateDeletionRequest.form = updateDeletionRequestForm
/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::destroyFile
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:243
 * @route '/projects/{project}/files/{file}'
 */
export const destroyFile = (args: { project: number | { id: number }, file: number | { id: number } } | [project: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyFile.url(args, options),
    method: 'delete',
})

destroyFile.definition = {
    methods: ["delete"],
    url: '/projects/{project}/files/{file}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::destroyFile
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:243
 * @route '/projects/{project}/files/{file}'
 */
destroyFile.url = (args: { project: number | { id: number }, file: number | { id: number } } | [project: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions) => {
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

    return destroyFile.definition.url
            .replace('{project}', parsedArgs.project.toString())
            .replace('{file}', parsedArgs.file.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::destroyFile
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:243
 * @route '/projects/{project}/files/{file}'
 */
destroyFile.delete = (args: { project: number | { id: number }, file: number | { id: number } } | [project: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyFile.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::destroyFile
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:243
 * @route '/projects/{project}/files/{file}'
 */
    const destroyFileForm = (args: { project: number | { id: number }, file: number | { id: number } } | [project: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroyFile.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Projects\Files\ProjectFilesController::destroyFile
 * @see app/Http/Controllers/Projects/Files/ProjectFilesController.php:243
 * @route '/projects/{project}/files/{file}'
 */
        destroyFileForm.delete = (args: { project: number | { id: number }, file: number | { id: number } } | [project: number | { id: number }, file: number | { id: number } ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroyFile.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroyFile.form = destroyFileForm
const ProjectFilesController = { index, storeFolder, updateFolder, updateFolderPermissions, upload, storeDeletionRequest, updateDeletionRequest, destroyFile }

export default ProjectFilesController