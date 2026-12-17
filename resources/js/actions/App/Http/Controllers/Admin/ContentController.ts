import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Admin\ContentController::modules
 * @see app/Http/Controllers/Admin/ContentController.php:23
 * @route '/admin/konten/modul'
 */
export const modules = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: modules.url(options),
    method: 'get',
})

modules.definition = {
    methods: ["get","head"],
    url: '/admin/konten/modul',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\ContentController::modules
 * @see app/Http/Controllers/Admin/ContentController.php:23
 * @route '/admin/konten/modul'
 */
modules.url = (options?: RouteQueryOptions) => {
    return modules.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentController::modules
 * @see app/Http/Controllers/Admin/ContentController.php:23
 * @route '/admin/konten/modul'
 */
modules.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: modules.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\ContentController::modules
 * @see app/Http/Controllers/Admin/ContentController.php:23
 * @route '/admin/konten/modul'
 */
modules.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: modules.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\ContentController::modules
 * @see app/Http/Controllers/Admin/ContentController.php:23
 * @route '/admin/konten/modul'
 */
    const modulesForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: modules.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentController::modules
 * @see app/Http/Controllers/Admin/ContentController.php:23
 * @route '/admin/konten/modul'
 */
        modulesForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: modules.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\ContentController::modules
 * @see app/Http/Controllers/Admin/ContentController.php:23
 * @route '/admin/konten/modul'
 */
        modulesForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: modules.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    modules.form = modulesForm
/**
* @see \App\Http\Controllers\Admin\ContentController::module
 * @see app/Http/Controllers/Admin/ContentController.php:45
 * @route '/admin/konten/modul/{module}'
 */
export const module = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: module.url(args, options),
    method: 'get',
})

module.definition = {
    methods: ["get","head"],
    url: '/admin/konten/modul/{module}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\ContentController::module
 * @see app/Http/Controllers/Admin/ContentController.php:45
 * @route '/admin/konten/modul/{module}'
 */
module.url = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return module.definition.url
            .replace('{module}', parsedArgs.module.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentController::module
 * @see app/Http/Controllers/Admin/ContentController.php:45
 * @route '/admin/konten/modul/{module}'
 */
module.get = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: module.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\ContentController::module
 * @see app/Http/Controllers/Admin/ContentController.php:45
 * @route '/admin/konten/modul/{module}'
 */
module.head = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: module.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\ContentController::module
 * @see app/Http/Controllers/Admin/ContentController.php:45
 * @route '/admin/konten/modul/{module}'
 */
    const moduleForm = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: module.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentController::module
 * @see app/Http/Controllers/Admin/ContentController.php:45
 * @route '/admin/konten/modul/{module}'
 */
        moduleForm.get = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: module.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\ContentController::module
 * @see app/Http/Controllers/Admin/ContentController.php:45
 * @route '/admin/konten/modul/{module}'
 */
        moduleForm.head = (args: { module: number | { id: number } } | [module: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: module.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    module.form = moduleForm
/**
* @see \App\Http\Controllers\Admin\ContentController::quiz
 * @see app/Http/Controllers/Admin/ContentController.php:77
 * @route '/admin/konten/kuis'
 */
export const quiz = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: quiz.url(options),
    method: 'get',
})

quiz.definition = {
    methods: ["get","head"],
    url: '/admin/konten/kuis',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\ContentController::quiz
 * @see app/Http/Controllers/Admin/ContentController.php:77
 * @route '/admin/konten/kuis'
 */
quiz.url = (options?: RouteQueryOptions) => {
    return quiz.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentController::quiz
 * @see app/Http/Controllers/Admin/ContentController.php:77
 * @route '/admin/konten/kuis'
 */
quiz.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: quiz.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\ContentController::quiz
 * @see app/Http/Controllers/Admin/ContentController.php:77
 * @route '/admin/konten/kuis'
 */
quiz.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: quiz.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\ContentController::quiz
 * @see app/Http/Controllers/Admin/ContentController.php:77
 * @route '/admin/konten/kuis'
 */
    const quizForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: quiz.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentController::quiz
 * @see app/Http/Controllers/Admin/ContentController.php:77
 * @route '/admin/konten/kuis'
 */
        quizForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: quiz.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\ContentController::quiz
 * @see app/Http/Controllers/Admin/ContentController.php:77
 * @route '/admin/konten/kuis'
 */
        quizForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: quiz.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    quiz.form = quizForm
/**
* @see \App\Http\Controllers\Admin\ContentController::instruments
 * @see app/Http/Controllers/Admin/ContentController.php:100
 * @route '/admin/konten/instrumen'
 */
export const instruments = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: instruments.url(options),
    method: 'get',
})

instruments.definition = {
    methods: ["get","head"],
    url: '/admin/konten/instrumen',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\ContentController::instruments
 * @see app/Http/Controllers/Admin/ContentController.php:100
 * @route '/admin/konten/instrumen'
 */
instruments.url = (options?: RouteQueryOptions) => {
    return instruments.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentController::instruments
 * @see app/Http/Controllers/Admin/ContentController.php:100
 * @route '/admin/konten/instrumen'
 */
instruments.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: instruments.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\ContentController::instruments
 * @see app/Http/Controllers/Admin/ContentController.php:100
 * @route '/admin/konten/instrumen'
 */
instruments.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: instruments.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\ContentController::instruments
 * @see app/Http/Controllers/Admin/ContentController.php:100
 * @route '/admin/konten/instrumen'
 */
    const instrumentsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: instruments.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentController::instruments
 * @see app/Http/Controllers/Admin/ContentController.php:100
 * @route '/admin/konten/instrumen'
 */
        instrumentsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: instruments.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\ContentController::instruments
 * @see app/Http/Controllers/Admin/ContentController.php:100
 * @route '/admin/konten/instrumen'
 */
        instrumentsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: instruments.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    instruments.form = instrumentsForm
/**
* @see \App\Http\Controllers\Admin\ContentController::tts
 * @see app/Http/Controllers/Admin/ContentController.php:130
 * @route '/admin/konten/tts'
 */
export const tts = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: tts.url(options),
    method: 'get',
})

tts.definition = {
    methods: ["get","head"],
    url: '/admin/konten/tts',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\ContentController::tts
 * @see app/Http/Controllers/Admin/ContentController.php:130
 * @route '/admin/konten/tts'
 */
tts.url = (options?: RouteQueryOptions) => {
    return tts.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentController::tts
 * @see app/Http/Controllers/Admin/ContentController.php:130
 * @route '/admin/konten/tts'
 */
tts.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: tts.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\ContentController::tts
 * @see app/Http/Controllers/Admin/ContentController.php:130
 * @route '/admin/konten/tts'
 */
tts.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: tts.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\ContentController::tts
 * @see app/Http/Controllers/Admin/ContentController.php:130
 * @route '/admin/konten/tts'
 */
    const ttsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: tts.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentController::tts
 * @see app/Http/Controllers/Admin/ContentController.php:130
 * @route '/admin/konten/tts'
 */
        ttsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: tts.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\ContentController::tts
 * @see app/Http/Controllers/Admin/ContentController.php:130
 * @route '/admin/konten/tts'
 */
        ttsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: tts.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    tts.form = ttsForm
const ContentController = { modules, module, quiz, instruments, tts }

export default ContentController