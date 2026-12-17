import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\ConsentController::show
 * @see app/Http/Controllers/ConsentController.php:17
 * @route '/persetujuan'
 */
export const show = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/persetujuan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ConsentController::show
 * @see app/Http/Controllers/ConsentController.php:17
 * @route '/persetujuan'
 */
show.url = (options?: RouteQueryOptions) => {
    return show.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ConsentController::show
 * @see app/Http/Controllers/ConsentController.php:17
 * @route '/persetujuan'
 */
show.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\ConsentController::show
 * @see app/Http/Controllers/ConsentController.php:17
 * @route '/persetujuan'
 */
show.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\ConsentController::show
 * @see app/Http/Controllers/ConsentController.php:17
 * @route '/persetujuan'
 */
    const showForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\ConsentController::show
 * @see app/Http/Controllers/ConsentController.php:17
 * @route '/persetujuan'
 */
        showForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\ConsentController::show
 * @see app/Http/Controllers/ConsentController.php:17
 * @route '/persetujuan'
 */
        showForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
/**
* @see \App\Http\Controllers\ConsentController::store
 * @see app/Http/Controllers/ConsentController.php:36
 * @route '/persetujuan'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/persetujuan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ConsentController::store
 * @see app/Http/Controllers/ConsentController.php:36
 * @route '/persetujuan'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ConsentController::store
 * @see app/Http/Controllers/ConsentController.php:36
 * @route '/persetujuan'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ConsentController::store
 * @see app/Http/Controllers/ConsentController.php:36
 * @route '/persetujuan'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ConsentController::store
 * @see app/Http/Controllers/ConsentController.php:36
 * @route '/persetujuan'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
const consent = {
    show: Object.assign(show, show),
store: Object.assign(store, store),
}

export default consent