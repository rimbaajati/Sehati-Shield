import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeModule
 * @see app/Http/Controllers/Admin/ContentCrudController.php:39
 * @route '/admin/konten/modul'
 */
export const storeModule = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeModule.url(options),
    method: 'post',
})

storeModule.definition = {
    methods: ["post"],
    url: '/admin/konten/modul',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeModule
 * @see app/Http/Controllers/Admin/ContentCrudController.php:39
 * @route '/admin/konten/modul'
 */
storeModule.url = (options?: RouteQueryOptions) => {
    return storeModule.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeModule
 * @see app/Http/Controllers/Admin/ContentCrudController.php:39
 * @route '/admin/konten/modul'
 */
storeModule.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeModule.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeModule
 * @see app/Http/Controllers/Admin/ContentCrudController.php:39
 * @route '/admin/konten/modul'
 */
    const storeModuleForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storeModule.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeModule
 * @see app/Http/Controllers/Admin/ContentCrudController.php:39
 * @route '/admin/konten/modul'
 */
        storeModuleForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storeModule.url(options),
            method: 'post',
        })
    
    storeModule.form = storeModuleForm
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateModule
 * @see app/Http/Controllers/Admin/ContentCrudController.php:51
 * @route '/admin/konten/modul/{module}'
 */
export const updateModule = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateModule.url(args, options),
    method: 'patch',
})

updateModule.definition = {
    methods: ["patch"],
    url: '/admin/konten/modul/{module}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateModule
 * @see app/Http/Controllers/Admin/ContentCrudController.php:51
 * @route '/admin/konten/modul/{module}'
 */
updateModule.url = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { module: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { module: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    module: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        module: typeof args.module === 'object'
                ? args.module.id
                : args.module,
                }

    return updateModule.definition.url
            .replace('{module}', parsedArgs.module.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateModule
 * @see app/Http/Controllers/Admin/ContentCrudController.php:51
 * @route '/admin/konten/modul/{module}'
 */
updateModule.patch = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateModule.url(args, options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateModule
 * @see app/Http/Controllers/Admin/ContentCrudController.php:51
 * @route '/admin/konten/modul/{module}'
 */
    const updateModuleForm = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateModule.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PATCH',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateModule
 * @see app/Http/Controllers/Admin/ContentCrudController.php:51
 * @route '/admin/konten/modul/{module}'
 */
        updateModuleForm.patch = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateModule.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PATCH',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updateModule.form = updateModuleForm
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyModule
 * @see app/Http/Controllers/Admin/ContentCrudController.php:71
 * @route '/admin/konten/modul/{module}'
 */
export const destroyModule = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyModule.url(args, options),
    method: 'delete',
})

destroyModule.definition = {
    methods: ["delete"],
    url: '/admin/konten/modul/{module}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyModule
 * @see app/Http/Controllers/Admin/ContentCrudController.php:71
 * @route '/admin/konten/modul/{module}'
 */
destroyModule.url = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { module: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { module: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    module: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        module: typeof args.module === 'object'
                ? args.module.id
                : args.module,
                }

    return destroyModule.definition.url
            .replace('{module}', parsedArgs.module.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyModule
 * @see app/Http/Controllers/Admin/ContentCrudController.php:71
 * @route '/admin/konten/modul/{module}'
 */
destroyModule.delete = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyModule.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyModule
 * @see app/Http/Controllers/Admin/ContentCrudController.php:71
 * @route '/admin/konten/modul/{module}'
 */
    const destroyModuleForm = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroyModule.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyModule
 * @see app/Http/Controllers/Admin/ContentCrudController.php:71
 * @route '/admin/konten/modul/{module}'
 */
        destroyModuleForm.delete = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroyModule.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroyModule.form = destroyModuleForm
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeCard
 * @see app/Http/Controllers/Admin/ContentCrudController.php:92
 * @route '/admin/konten/modul/{module}/kartu'
 */
export const storeCard = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeCard.url(args, options),
    method: 'post',
})

storeCard.definition = {
    methods: ["post"],
    url: '/admin/konten/modul/{module}/kartu',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeCard
 * @see app/Http/Controllers/Admin/ContentCrudController.php:92
 * @route '/admin/konten/modul/{module}/kartu'
 */
storeCard.url = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { module: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { module: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    module: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        module: typeof args.module === 'object'
                ? args.module.id
                : args.module,
                }

    return storeCard.definition.url
            .replace('{module}', parsedArgs.module.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeCard
 * @see app/Http/Controllers/Admin/ContentCrudController.php:92
 * @route '/admin/konten/modul/{module}/kartu'
 */
storeCard.post = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeCard.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeCard
 * @see app/Http/Controllers/Admin/ContentCrudController.php:92
 * @route '/admin/konten/modul/{module}/kartu'
 */
    const storeCardForm = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storeCard.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeCard
 * @see app/Http/Controllers/Admin/ContentCrudController.php:92
 * @route '/admin/konten/modul/{module}/kartu'
 */
        storeCardForm.post = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storeCard.url(args, options),
            method: 'post',
        })
    
    storeCard.form = storeCardForm
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateCard
 * @see app/Http/Controllers/Admin/ContentCrudController.php:104
 * @route '/admin/konten/kartu/{card}'
 */
export const updateCard = (args: { card: number | { id: number } } | [card: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateCard.url(args, options),
    method: 'patch',
})

updateCard.definition = {
    methods: ["patch"],
    url: '/admin/konten/kartu/{card}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateCard
 * @see app/Http/Controllers/Admin/ContentCrudController.php:104
 * @route '/admin/konten/kartu/{card}'
 */
updateCard.url = (args: { card: number | { id: number } } | [card: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { card: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { card: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    card: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        card: typeof args.card === 'object'
                ? args.card.id
                : args.card,
                }

    return updateCard.definition.url
            .replace('{card}', parsedArgs.card.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateCard
 * @see app/Http/Controllers/Admin/ContentCrudController.php:104
 * @route '/admin/konten/kartu/{card}'
 */
updateCard.patch = (args: { card: number | { id: number } } | [card: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateCard.url(args, options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateCard
 * @see app/Http/Controllers/Admin/ContentCrudController.php:104
 * @route '/admin/konten/kartu/{card}'
 */
    const updateCardForm = (args: { card: number | { id: number } } | [card: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateCard.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PATCH',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateCard
 * @see app/Http/Controllers/Admin/ContentCrudController.php:104
 * @route '/admin/konten/kartu/{card}'
 */
        updateCardForm.patch = (args: { card: number | { id: number } } | [card: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateCard.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PATCH',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updateCard.form = updateCardForm
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyCard
 * @see app/Http/Controllers/Admin/ContentCrudController.php:116
 * @route '/admin/konten/kartu/{card}'
 */
export const destroyCard = (args: { card: number | { id: number } } | [card: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyCard.url(args, options),
    method: 'delete',
})

destroyCard.definition = {
    methods: ["delete"],
    url: '/admin/konten/kartu/{card}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyCard
 * @see app/Http/Controllers/Admin/ContentCrudController.php:116
 * @route '/admin/konten/kartu/{card}'
 */
destroyCard.url = (args: { card: number | { id: number } } | [card: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { card: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { card: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    card: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        card: typeof args.card === 'object'
                ? args.card.id
                : args.card,
                }

    return destroyCard.definition.url
            .replace('{card}', parsedArgs.card.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyCard
 * @see app/Http/Controllers/Admin/ContentCrudController.php:116
 * @route '/admin/konten/kartu/{card}'
 */
destroyCard.delete = (args: { card: number | { id: number } } | [card: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyCard.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyCard
 * @see app/Http/Controllers/Admin/ContentCrudController.php:116
 * @route '/admin/konten/kartu/{card}'
 */
    const destroyCardForm = (args: { card: number | { id: number } } | [card: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroyCard.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyCard
 * @see app/Http/Controllers/Admin/ContentCrudController.php:116
 * @route '/admin/konten/kartu/{card}'
 */
        destroyCardForm.delete = (args: { card: number | { id: number } } | [card: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroyCard.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroyCard.form = destroyCardForm
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeQuizQuestion
 * @see app/Http/Controllers/Admin/ContentCrudController.php:130
 * @route '/admin/konten/modul/{module}/kuis'
 */
export const storeQuizQuestion = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeQuizQuestion.url(args, options),
    method: 'post',
})

storeQuizQuestion.definition = {
    methods: ["post"],
    url: '/admin/konten/modul/{module}/kuis',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeQuizQuestion
 * @see app/Http/Controllers/Admin/ContentCrudController.php:130
 * @route '/admin/konten/modul/{module}/kuis'
 */
storeQuizQuestion.url = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { module: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { module: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    module: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        module: typeof args.module === 'object'
                ? args.module.id
                : args.module,
                }

    return storeQuizQuestion.definition.url
            .replace('{module}', parsedArgs.module.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeQuizQuestion
 * @see app/Http/Controllers/Admin/ContentCrudController.php:130
 * @route '/admin/konten/modul/{module}/kuis'
 */
storeQuizQuestion.post = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeQuizQuestion.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeQuizQuestion
 * @see app/Http/Controllers/Admin/ContentCrudController.php:130
 * @route '/admin/konten/modul/{module}/kuis'
 */
    const storeQuizQuestionForm = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storeQuizQuestion.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeQuizQuestion
 * @see app/Http/Controllers/Admin/ContentCrudController.php:130
 * @route '/admin/konten/modul/{module}/kuis'
 */
        storeQuizQuestionForm.post = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storeQuizQuestion.url(args, options),
            method: 'post',
        })
    
    storeQuizQuestion.form = storeQuizQuestionForm
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateQuizQuestion
 * @see app/Http/Controllers/Admin/ContentCrudController.php:142
 * @route '/admin/konten/kuis/{question}'
 */
export const updateQuizQuestion = (args: { question: number | { id: number } } | [question: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateQuizQuestion.url(args, options),
    method: 'patch',
})

updateQuizQuestion.definition = {
    methods: ["patch"],
    url: '/admin/konten/kuis/{question}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateQuizQuestion
 * @see app/Http/Controllers/Admin/ContentCrudController.php:142
 * @route '/admin/konten/kuis/{question}'
 */
updateQuizQuestion.url = (args: { question: number | { id: number } } | [question: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { question: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { question: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    question: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        question: typeof args.question === 'object'
                ? args.question.id
                : args.question,
                }

    return updateQuizQuestion.definition.url
            .replace('{question}', parsedArgs.question.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateQuizQuestion
 * @see app/Http/Controllers/Admin/ContentCrudController.php:142
 * @route '/admin/konten/kuis/{question}'
 */
updateQuizQuestion.patch = (args: { question: number | { id: number } } | [question: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateQuizQuestion.url(args, options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateQuizQuestion
 * @see app/Http/Controllers/Admin/ContentCrudController.php:142
 * @route '/admin/konten/kuis/{question}'
 */
    const updateQuizQuestionForm = (args: { question: number | { id: number } } | [question: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateQuizQuestion.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PATCH',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateQuizQuestion
 * @see app/Http/Controllers/Admin/ContentCrudController.php:142
 * @route '/admin/konten/kuis/{question}'
 */
        updateQuizQuestionForm.patch = (args: { question: number | { id: number } } | [question: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateQuizQuestion.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PATCH',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updateQuizQuestion.form = updateQuizQuestionForm
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyQuizQuestion
 * @see app/Http/Controllers/Admin/ContentCrudController.php:154
 * @route '/admin/konten/kuis/{question}'
 */
export const destroyQuizQuestion = (args: { question: number | { id: number } } | [question: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyQuizQuestion.url(args, options),
    method: 'delete',
})

destroyQuizQuestion.definition = {
    methods: ["delete"],
    url: '/admin/konten/kuis/{question}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyQuizQuestion
 * @see app/Http/Controllers/Admin/ContentCrudController.php:154
 * @route '/admin/konten/kuis/{question}'
 */
destroyQuizQuestion.url = (args: { question: number | { id: number } } | [question: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { question: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { question: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    question: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        question: typeof args.question === 'object'
                ? args.question.id
                : args.question,
                }

    return destroyQuizQuestion.definition.url
            .replace('{question}', parsedArgs.question.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyQuizQuestion
 * @see app/Http/Controllers/Admin/ContentCrudController.php:154
 * @route '/admin/konten/kuis/{question}'
 */
destroyQuizQuestion.delete = (args: { question: number | { id: number } } | [question: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyQuizQuestion.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyQuizQuestion
 * @see app/Http/Controllers/Admin/ContentCrudController.php:154
 * @route '/admin/konten/kuis/{question}'
 */
    const destroyQuizQuestionForm = (args: { question: number | { id: number } } | [question: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroyQuizQuestion.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyQuizQuestion
 * @see app/Http/Controllers/Admin/ContentCrudController.php:154
 * @route '/admin/konten/kuis/{question}'
 */
        destroyQuizQuestionForm.delete = (args: { question: number | { id: number } } | [question: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroyQuizQuestion.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroyQuizQuestion.form = destroyQuizQuestionForm
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeAssessmentItem
 * @see app/Http/Controllers/Admin/ContentCrudController.php:168
 * @route '/admin/konten/instrumen'
 */
export const storeAssessmentItem = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeAssessmentItem.url(options),
    method: 'post',
})

storeAssessmentItem.definition = {
    methods: ["post"],
    url: '/admin/konten/instrumen',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeAssessmentItem
 * @see app/Http/Controllers/Admin/ContentCrudController.php:168
 * @route '/admin/konten/instrumen'
 */
storeAssessmentItem.url = (options?: RouteQueryOptions) => {
    return storeAssessmentItem.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeAssessmentItem
 * @see app/Http/Controllers/Admin/ContentCrudController.php:168
 * @route '/admin/konten/instrumen'
 */
storeAssessmentItem.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeAssessmentItem.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeAssessmentItem
 * @see app/Http/Controllers/Admin/ContentCrudController.php:168
 * @route '/admin/konten/instrumen'
 */
    const storeAssessmentItemForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storeAssessmentItem.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeAssessmentItem
 * @see app/Http/Controllers/Admin/ContentCrudController.php:168
 * @route '/admin/konten/instrumen'
 */
        storeAssessmentItemForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storeAssessmentItem.url(options),
            method: 'post',
        })
    
    storeAssessmentItem.form = storeAssessmentItemForm
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateInstrumentVersion
 * @see app/Http/Controllers/Admin/ContentCrudController.php:228
 * @route '/admin/konten/instrumen/versi'
 */
export const updateInstrumentVersion = (options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateInstrumentVersion.url(options),
    method: 'patch',
})

updateInstrumentVersion.definition = {
    methods: ["patch"],
    url: '/admin/konten/instrumen/versi',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateInstrumentVersion
 * @see app/Http/Controllers/Admin/ContentCrudController.php:228
 * @route '/admin/konten/instrumen/versi'
 */
updateInstrumentVersion.url = (options?: RouteQueryOptions) => {
    return updateInstrumentVersion.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateInstrumentVersion
 * @see app/Http/Controllers/Admin/ContentCrudController.php:228
 * @route '/admin/konten/instrumen/versi'
 */
updateInstrumentVersion.patch = (options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateInstrumentVersion.url(options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateInstrumentVersion
 * @see app/Http/Controllers/Admin/ContentCrudController.php:228
 * @route '/admin/konten/instrumen/versi'
 */
    const updateInstrumentVersionForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateInstrumentVersion.url({
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PATCH',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateInstrumentVersion
 * @see app/Http/Controllers/Admin/ContentCrudController.php:228
 * @route '/admin/konten/instrumen/versi'
 */
        updateInstrumentVersionForm.patch = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateInstrumentVersion.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PATCH',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updateInstrumentVersion.form = updateInstrumentVersionForm
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateAssessmentItem
 * @see app/Http/Controllers/Admin/ContentCrudController.php:188
 * @route '/admin/konten/instrumen/{item}'
 */
export const updateAssessmentItem = (args: { item: number | { id: number } } | [item: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateAssessmentItem.url(args, options),
    method: 'patch',
})

updateAssessmentItem.definition = {
    methods: ["patch"],
    url: '/admin/konten/instrumen/{item}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateAssessmentItem
 * @see app/Http/Controllers/Admin/ContentCrudController.php:188
 * @route '/admin/konten/instrumen/{item}'
 */
updateAssessmentItem.url = (args: { item: number | { id: number } } | [item: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { item: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { item: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    item: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        item: typeof args.item === 'object'
                ? args.item.id
                : args.item,
                }

    return updateAssessmentItem.definition.url
            .replace('{item}', parsedArgs.item.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateAssessmentItem
 * @see app/Http/Controllers/Admin/ContentCrudController.php:188
 * @route '/admin/konten/instrumen/{item}'
 */
updateAssessmentItem.patch = (args: { item: number | { id: number } } | [item: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateAssessmentItem.url(args, options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateAssessmentItem
 * @see app/Http/Controllers/Admin/ContentCrudController.php:188
 * @route '/admin/konten/instrumen/{item}'
 */
    const updateAssessmentItemForm = (args: { item: number | { id: number } } | [item: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateAssessmentItem.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PATCH',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateAssessmentItem
 * @see app/Http/Controllers/Admin/ContentCrudController.php:188
 * @route '/admin/konten/instrumen/{item}'
 */
        updateAssessmentItemForm.patch = (args: { item: number | { id: number } } | [item: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateAssessmentItem.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PATCH',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updateAssessmentItem.form = updateAssessmentItemForm
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyAssessmentItem
 * @see app/Http/Controllers/Admin/ContentCrudController.php:210
 * @route '/admin/konten/instrumen/{item}'
 */
export const destroyAssessmentItem = (args: { item: number | { id: number } } | [item: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyAssessmentItem.url(args, options),
    method: 'delete',
})

destroyAssessmentItem.definition = {
    methods: ["delete"],
    url: '/admin/konten/instrumen/{item}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyAssessmentItem
 * @see app/Http/Controllers/Admin/ContentCrudController.php:210
 * @route '/admin/konten/instrumen/{item}'
 */
destroyAssessmentItem.url = (args: { item: number | { id: number } } | [item: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { item: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { item: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    item: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        item: typeof args.item === 'object'
                ? args.item.id
                : args.item,
                }

    return destroyAssessmentItem.definition.url
            .replace('{item}', parsedArgs.item.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyAssessmentItem
 * @see app/Http/Controllers/Admin/ContentCrudController.php:210
 * @route '/admin/konten/instrumen/{item}'
 */
destroyAssessmentItem.delete = (args: { item: number | { id: number } } | [item: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyAssessmentItem.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyAssessmentItem
 * @see app/Http/Controllers/Admin/ContentCrudController.php:210
 * @route '/admin/konten/instrumen/{item}'
 */
    const destroyAssessmentItemForm = (args: { item: number | { id: number } } | [item: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroyAssessmentItem.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyAssessmentItem
 * @see app/Http/Controllers/Admin/ContentCrudController.php:210
 * @route '/admin/konten/instrumen/{item}'
 */
        destroyAssessmentItemForm.delete = (args: { item: number | { id: number } } | [item: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroyAssessmentItem.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroyAssessmentItem.form = destroyAssessmentItemForm
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeCrosswordWord
 * @see app/Http/Controllers/Admin/ContentCrudController.php:246
 * @route '/admin/konten/tts/kata'
 */
export const storeCrosswordWord = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeCrosswordWord.url(options),
    method: 'post',
})

storeCrosswordWord.definition = {
    methods: ["post"],
    url: '/admin/konten/tts/kata',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeCrosswordWord
 * @see app/Http/Controllers/Admin/ContentCrudController.php:246
 * @route '/admin/konten/tts/kata'
 */
storeCrosswordWord.url = (options?: RouteQueryOptions) => {
    return storeCrosswordWord.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeCrosswordWord
 * @see app/Http/Controllers/Admin/ContentCrudController.php:246
 * @route '/admin/konten/tts/kata'
 */
storeCrosswordWord.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeCrosswordWord.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeCrosswordWord
 * @see app/Http/Controllers/Admin/ContentCrudController.php:246
 * @route '/admin/konten/tts/kata'
 */
    const storeCrosswordWordForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storeCrosswordWord.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeCrosswordWord
 * @see app/Http/Controllers/Admin/ContentCrudController.php:246
 * @route '/admin/konten/tts/kata'
 */
        storeCrosswordWordForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storeCrosswordWord.url(options),
            method: 'post',
        })
    
    storeCrosswordWord.form = storeCrosswordWordForm
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateCrosswordWord
 * @see app/Http/Controllers/Admin/ContentCrudController.php:265
 * @route '/admin/konten/tts/kata/{word}'
 */
export const updateCrosswordWord = (args: { word: number | { id: number } } | [word: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateCrosswordWord.url(args, options),
    method: 'patch',
})

updateCrosswordWord.definition = {
    methods: ["patch"],
    url: '/admin/konten/tts/kata/{word}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateCrosswordWord
 * @see app/Http/Controllers/Admin/ContentCrudController.php:265
 * @route '/admin/konten/tts/kata/{word}'
 */
updateCrosswordWord.url = (args: { word: number | { id: number } } | [word: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { word: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { word: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    word: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        word: typeof args.word === 'object'
                ? args.word.id
                : args.word,
                }

    return updateCrosswordWord.definition.url
            .replace('{word}', parsedArgs.word.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateCrosswordWord
 * @see app/Http/Controllers/Admin/ContentCrudController.php:265
 * @route '/admin/konten/tts/kata/{word}'
 */
updateCrosswordWord.patch = (args: { word: number | { id: number } } | [word: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateCrosswordWord.url(args, options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateCrosswordWord
 * @see app/Http/Controllers/Admin/ContentCrudController.php:265
 * @route '/admin/konten/tts/kata/{word}'
 */
    const updateCrosswordWordForm = (args: { word: number | { id: number } } | [word: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateCrosswordWord.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PATCH',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateCrosswordWord
 * @see app/Http/Controllers/Admin/ContentCrudController.php:265
 * @route '/admin/konten/tts/kata/{word}'
 */
        updateCrosswordWordForm.patch = (args: { word: number | { id: number } } | [word: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateCrosswordWord.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PATCH',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updateCrosswordWord.form = updateCrosswordWordForm
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyCrosswordWord
 * @see app/Http/Controllers/Admin/ContentCrudController.php:294
 * @route '/admin/konten/tts/kata/{word}'
 */
export const destroyCrosswordWord = (args: { word: number | { id: number } } | [word: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyCrosswordWord.url(args, options),
    method: 'delete',
})

destroyCrosswordWord.definition = {
    methods: ["delete"],
    url: '/admin/konten/tts/kata/{word}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyCrosswordWord
 * @see app/Http/Controllers/Admin/ContentCrudController.php:294
 * @route '/admin/konten/tts/kata/{word}'
 */
destroyCrosswordWord.url = (args: { word: number | { id: number } } | [word: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { word: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { word: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    word: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        word: typeof args.word === 'object'
                ? args.word.id
                : args.word,
                }

    return destroyCrosswordWord.definition.url
            .replace('{word}', parsedArgs.word.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyCrosswordWord
 * @see app/Http/Controllers/Admin/ContentCrudController.php:294
 * @route '/admin/konten/tts/kata/{word}'
 */
destroyCrosswordWord.delete = (args: { word: number | { id: number } } | [word: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyCrosswordWord.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyCrosswordWord
 * @see app/Http/Controllers/Admin/ContentCrudController.php:294
 * @route '/admin/konten/tts/kata/{word}'
 */
    const destroyCrosswordWordForm = (args: { word: number | { id: number } } | [word: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroyCrosswordWord.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyCrosswordWord
 * @see app/Http/Controllers/Admin/ContentCrudController.php:294
 * @route '/admin/konten/tts/kata/{word}'
 */
        destroyCrosswordWordForm.delete = (args: { word: number | { id: number } } | [word: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroyCrosswordWord.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroyCrosswordWord.form = destroyCrosswordWordForm
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeCrosswordFact
 * @see app/Http/Controllers/Admin/ContentCrudController.php:310
 * @route '/admin/konten/tts/fakta'
 */
export const storeCrosswordFact = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeCrosswordFact.url(options),
    method: 'post',
})

storeCrosswordFact.definition = {
    methods: ["post"],
    url: '/admin/konten/tts/fakta',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeCrosswordFact
 * @see app/Http/Controllers/Admin/ContentCrudController.php:310
 * @route '/admin/konten/tts/fakta'
 */
storeCrosswordFact.url = (options?: RouteQueryOptions) => {
    return storeCrosswordFact.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeCrosswordFact
 * @see app/Http/Controllers/Admin/ContentCrudController.php:310
 * @route '/admin/konten/tts/fakta'
 */
storeCrosswordFact.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeCrosswordFact.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeCrosswordFact
 * @see app/Http/Controllers/Admin/ContentCrudController.php:310
 * @route '/admin/konten/tts/fakta'
 */
    const storeCrosswordFactForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storeCrosswordFact.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentCrudController::storeCrosswordFact
 * @see app/Http/Controllers/Admin/ContentCrudController.php:310
 * @route '/admin/konten/tts/fakta'
 */
        storeCrosswordFactForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storeCrosswordFact.url(options),
            method: 'post',
        })
    
    storeCrosswordFact.form = storeCrosswordFactForm
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateCrosswordFact
 * @see app/Http/Controllers/Admin/ContentCrudController.php:321
 * @route '/admin/konten/tts/fakta/{fact}'
 */
export const updateCrosswordFact = (args: { fact: number | { id: number } } | [fact: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateCrosswordFact.url(args, options),
    method: 'patch',
})

updateCrosswordFact.definition = {
    methods: ["patch"],
    url: '/admin/konten/tts/fakta/{fact}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateCrosswordFact
 * @see app/Http/Controllers/Admin/ContentCrudController.php:321
 * @route '/admin/konten/tts/fakta/{fact}'
 */
updateCrosswordFact.url = (args: { fact: number | { id: number } } | [fact: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { fact: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { fact: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    fact: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        fact: typeof args.fact === 'object'
                ? args.fact.id
                : args.fact,
                }

    return updateCrosswordFact.definition.url
            .replace('{fact}', parsedArgs.fact.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateCrosswordFact
 * @see app/Http/Controllers/Admin/ContentCrudController.php:321
 * @route '/admin/konten/tts/fakta/{fact}'
 */
updateCrosswordFact.patch = (args: { fact: number | { id: number } } | [fact: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: updateCrosswordFact.url(args, options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateCrosswordFact
 * @see app/Http/Controllers/Admin/ContentCrudController.php:321
 * @route '/admin/konten/tts/fakta/{fact}'
 */
    const updateCrosswordFactForm = (args: { fact: number | { id: number } } | [fact: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateCrosswordFact.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PATCH',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentCrudController::updateCrosswordFact
 * @see app/Http/Controllers/Admin/ContentCrudController.php:321
 * @route '/admin/konten/tts/fakta/{fact}'
 */
        updateCrosswordFactForm.patch = (args: { fact: number | { id: number } } | [fact: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateCrosswordFact.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PATCH',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    updateCrosswordFact.form = updateCrosswordFactForm
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyCrosswordFact
 * @see app/Http/Controllers/Admin/ContentCrudController.php:332
 * @route '/admin/konten/tts/fakta/{fact}'
 */
export const destroyCrosswordFact = (args: { fact: number | { id: number } } | [fact: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyCrosswordFact.url(args, options),
    method: 'delete',
})

destroyCrosswordFact.definition = {
    methods: ["delete"],
    url: '/admin/konten/tts/fakta/{fact}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyCrosswordFact
 * @see app/Http/Controllers/Admin/ContentCrudController.php:332
 * @route '/admin/konten/tts/fakta/{fact}'
 */
destroyCrosswordFact.url = (args: { fact: number | { id: number } } | [fact: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { fact: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { fact: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    fact: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        fact: typeof args.fact === 'object'
                ? args.fact.id
                : args.fact,
                }

    return destroyCrosswordFact.definition.url
            .replace('{fact}', parsedArgs.fact.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyCrosswordFact
 * @see app/Http/Controllers/Admin/ContentCrudController.php:332
 * @route '/admin/konten/tts/fakta/{fact}'
 */
destroyCrosswordFact.delete = (args: { fact: number | { id: number } } | [fact: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroyCrosswordFact.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyCrosswordFact
 * @see app/Http/Controllers/Admin/ContentCrudController.php:332
 * @route '/admin/konten/tts/fakta/{fact}'
 */
    const destroyCrosswordFactForm = (args: { fact: number | { id: number } } | [fact: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroyCrosswordFact.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroyCrosswordFact
 * @see app/Http/Controllers/Admin/ContentCrudController.php:332
 * @route '/admin/konten/tts/fakta/{fact}'
 */
        destroyCrosswordFactForm.delete = (args: { fact: number | { id: number } } | [fact: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroyCrosswordFact.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroyCrosswordFact.form = destroyCrosswordFactForm
const ContentCrudController = { storeModule, updateModule, destroyModule, storeCard, updateCard, destroyCard, storeQuizQuestion, updateQuizQuestion, destroyQuizQuestion, storeAssessmentItem, updateInstrumentVersion, updateAssessmentItem, destroyAssessmentItem, storeCrosswordWord, updateCrosswordWord, destroyCrosswordWord, storeCrosswordFact, updateCrosswordFact, destroyCrosswordFact }

export default ContentCrudController