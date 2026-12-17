import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\PrivacyController::show
 * @see app/Http/Controllers/PrivacyController.php:10
 * @route '/kebijakan-privasi'
 */
export const show = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/kebijakan-privasi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\PrivacyController::show
 * @see app/Http/Controllers/PrivacyController.php:10
 * @route '/kebijakan-privasi'
 */
show.url = (options?: RouteQueryOptions) => {
    return show.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\PrivacyController::show
 * @see app/Http/Controllers/PrivacyController.php:10
 * @route '/kebijakan-privasi'
 */
show.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\PrivacyController::show
 * @see app/Http/Controllers/PrivacyController.php:10
 * @route '/kebijakan-privasi'
 */
show.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\PrivacyController::show
 * @see app/Http/Controllers/PrivacyController.php:10
 * @route '/kebijakan-privasi'
 */
    const showForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\PrivacyController::show
 * @see app/Http/Controllers/PrivacyController.php:10
 * @route '/kebijakan-privasi'
 */
        showForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\PrivacyController::show
 * @see app/Http/Controllers/PrivacyController.php:10
 * @route '/kebijakan-privasi'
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
const privacy = {
    show: Object.assign(show, show),
}

export default privacy