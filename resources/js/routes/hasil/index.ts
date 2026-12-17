import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\HasilController::show
 * @see app/Http/Controllers/HasilController.php:21
 * @route '/hasil'
 */
export const show = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/hasil',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\HasilController::show
 * @see app/Http/Controllers/HasilController.php:21
 * @route '/hasil'
 */
show.url = (options?: RouteQueryOptions) => {
    return show.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\HasilController::show
 * @see app/Http/Controllers/HasilController.php:21
 * @route '/hasil'
 */
show.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\HasilController::show
 * @see app/Http/Controllers/HasilController.php:21
 * @route '/hasil'
 */
show.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\HasilController::show
 * @see app/Http/Controllers/HasilController.php:21
 * @route '/hasil'
 */
    const showForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\HasilController::show
 * @see app/Http/Controllers/HasilController.php:21
 * @route '/hasil'
 */
        showForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\HasilController::show
 * @see app/Http/Controllers/HasilController.php:21
 * @route '/hasil'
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
const hasil = {
    show: Object.assign(show, show),
}

export default hasil