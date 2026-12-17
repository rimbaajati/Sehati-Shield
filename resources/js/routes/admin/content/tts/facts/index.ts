import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::store
 * @see app/Http/Controllers/Admin/ContentCrudController.php:310
 * @route '/admin/konten/tts/fakta'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/admin/konten/tts/fakta',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::store
 * @see app/Http/Controllers/Admin/ContentCrudController.php:310
 * @route '/admin/konten/tts/fakta'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::store
 * @see app/Http/Controllers/Admin/ContentCrudController.php:310
 * @route '/admin/konten/tts/fakta'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::store
 * @see app/Http/Controllers/Admin/ContentCrudController.php:310
 * @route '/admin/konten/tts/fakta'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentCrudController::store
 * @see app/Http/Controllers/Admin/ContentCrudController.php:310
 * @route '/admin/konten/tts/fakta'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Admin\ContentCrudController::update
 * @see app/Http/Controllers/Admin/ContentCrudController.php:321
 * @route '/admin/konten/tts/fakta/{fact}'
 */
export const update = (args: { fact: number | { id: number } } | [fact: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

update.definition = {
    methods: ["patch"],
    url: '/admin/konten/tts/fakta/{fact}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::update
 * @see app/Http/Controllers/Admin/ContentCrudController.php:321
 * @route '/admin/konten/tts/fakta/{fact}'
 */
update.url = (args: { fact: number | { id: number } } | [fact: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return update.definition.url
            .replace('{fact}', parsedArgs.fact.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::update
 * @see app/Http/Controllers/Admin/ContentCrudController.php:321
 * @route '/admin/konten/tts/fakta/{fact}'
 */
update.patch = (args: { fact: number | { id: number } } | [fact: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::update
 * @see app/Http/Controllers/Admin/ContentCrudController.php:321
 * @route '/admin/konten/tts/fakta/{fact}'
 */
    const updateForm = (args: { fact: number | { id: number } } | [fact: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
 * @see app/Http/Controllers/Admin/ContentCrudController.php:321
 * @route '/admin/konten/tts/fakta/{fact}'
 */
        updateForm.patch = (args: { fact: number | { id: number } } | [fact: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
 * @see app/Http/Controllers/Admin/ContentCrudController.php:332
 * @route '/admin/konten/tts/fakta/{fact}'
 */
export const destroy = (args: { fact: number | { id: number } } | [fact: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/admin/konten/tts/fakta/{fact}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroy
 * @see app/Http/Controllers/Admin/ContentCrudController.php:332
 * @route '/admin/konten/tts/fakta/{fact}'
 */
destroy.url = (args: { fact: number | { id: number } } | [fact: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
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

    return destroy.definition.url
            .replace('{fact}', parsedArgs.fact.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroy
 * @see app/Http/Controllers/Admin/ContentCrudController.php:332
 * @route '/admin/konten/tts/fakta/{fact}'
 */
destroy.delete = (args: { fact: number | { id: number } } | [fact: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Admin\ContentCrudController::destroy
 * @see app/Http/Controllers/Admin/ContentCrudController.php:332
 * @route '/admin/konten/tts/fakta/{fact}'
 */
    const destroyForm = (args: { fact: number | { id: number } } | [fact: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
 * @see app/Http/Controllers/Admin/ContentCrudController.php:332
 * @route '/admin/konten/tts/fakta/{fact}'
 */
        destroyForm.delete = (args: { fact: number | { id: number } } | [fact: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
const facts = {
    store: Object.assign(store, store),
update: Object.assign(update, update),
destroy: Object.assign(destroy, destroy),
}

export default facts