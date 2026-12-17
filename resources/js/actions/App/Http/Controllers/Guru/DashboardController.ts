import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Guru\DashboardController::index
 * @see app/Http/Controllers/Guru/DashboardController.php:19
 * @route '/guru'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/guru',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Guru\DashboardController::index
 * @see app/Http/Controllers/Guru/DashboardController.php:19
 * @route '/guru'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Guru\DashboardController::index
 * @see app/Http/Controllers/Guru/DashboardController.php:19
 * @route '/guru'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Guru\DashboardController::index
 * @see app/Http/Controllers/Guru/DashboardController.php:19
 * @route '/guru'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Guru\DashboardController::index
 * @see app/Http/Controllers/Guru/DashboardController.php:19
 * @route '/guru'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Guru\DashboardController::index
 * @see app/Http/Controllers/Guru/DashboardController.php:19
 * @route '/guru'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Guru\DashboardController::index
 * @see app/Http/Controllers/Guru/DashboardController.php:19
 * @route '/guru'
 */
        indexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index.form = indexForm
const DashboardController = { index }

export default DashboardController