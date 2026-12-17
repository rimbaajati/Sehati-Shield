import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::store
 * @see app/Http/Controllers/Admin/ContentCrudController.php:246
 * @route '/admin/konten/tts/kata'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/admin/konten/tts/kata',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::store
 * @see app/Http/Controllers/Admin/ContentCrudController.php:246
 * @route '/admin/konten/tts/kata'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::store
 * @see app/Http/Controllers/Admin/ContentCrudController.php:246
 * @route '/admin/konten/tts/kata'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::store
 * @see app/Http/Controllers/Admin/ContentCrudController.php:246
 * @route '/admin/konten/tts/kata'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentCrudController::store
 * @see app/Http/Controllers/Admin/ContentCrudController.php:246
 * @route '/admin/konten/tts/kata'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::update
 * @see app/Http/Controllers/Admin/ContentCrudController.php:265
 * @route '/admin/konten/tts/kata/{word}'
 */
export const update = (args: { word: number | { id: number } } | [word: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

update.definition = {
    methods: ["patch"],
    url: '/admin/konten/tts/kata/{word}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::update
 * @see app/Http/Controllers/Admin/ContentCrudController.php:265
 * @route '/admin/konten/tts/kata/{word}'
 */
update.url = (args: { word: number | { id: number } } | [word: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return update.definition.url
            .replace('{word}', parsedArgs.word.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::update
 * @see app/Http/Controllers/Admin/ContentCrudController.php:265
 * @route '/admin/konten/tts/kata/{word}'
 */
update.patch = (args: { word: number | { id: number } } | [word: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::update
 * @see app/Http/Controllers/Admin/ContentCrudController.php:265
 * @route '/admin/konten/tts/kata/{word}'
 */
    const updateForm = (args: { word: number | { id: number } } | [word: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PATCH',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentCrudController::update
 * @see app/Http/Controllers/Admin/ContentCrudController.php:265
 * @route '/admin/konten/tts/kata/{word}'
 */
        updateForm.patch = (args: { word: number | { id: number } } | [word: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PATCH',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update.form = updateForm
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroy
 * @see app/Http/Controllers/Admin/ContentCrudController.php:294
 * @route '/admin/konten/tts/kata/{word}'
 */
export const destroy = (args: { word: number | { id: number } } | [word: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/admin/konten/tts/kata/{word}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroy
 * @see app/Http/Controllers/Admin/ContentCrudController.php:294
 * @route '/admin/konten/tts/kata/{word}'
 */
destroy.url = (args: { word: number | { id: number } } | [word: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return destroy.definition.url
            .replace('{word}', parsedArgs.word.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroy
 * @see app/Http/Controllers/Admin/ContentCrudController.php:294
 * @route '/admin/konten/tts/kata/{word}'
 */
destroy.delete = (args: { word: number | { id: number } } | [word: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroy
 * @see app/Http/Controllers/Admin/ContentCrudController.php:294
 * @route '/admin/konten/tts/kata/{word}'
 */
    const destroyForm = (args: { word: number | { id: number } } | [word: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroy
 * @see app/Http/Controllers/Admin/ContentCrudController.php:294
 * @route '/admin/konten/tts/kata/{word}'
 */
        destroyForm.delete = (args: { word: number | { id: number } } | [word: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
const words = {
    store: Object.assign(store, store),
update: Object.assign(update, update),
destroy: Object.assign(destroy, destroy),
}

export default words