import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
import participants from './participants'
import exports from './exports'
/**
* @see \App\Http\Controllers\Guru\DashboardController::dashboard
 * @see app/Http/Controllers/Guru/DashboardController.php:19
 * @route '/guru'
 */
export const dashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})

dashboard.definition = {
    methods: ["get","head"],
    url: '/guru',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Guru\DashboardController::dashboard
 * @see app/Http/Controllers/Guru/DashboardController.php:19
 * @route '/guru'
 */
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Guru\DashboardController::dashboard
 * @see app/Http/Controllers/Guru/DashboardController.php:19
 * @route '/guru'
 */
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Guru\DashboardController::dashboard
 * @see app/Http/Controllers/Guru/DashboardController.php:19
 * @route '/guru'
 */
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Guru\DashboardController::dashboard
 * @see app/Http/Controllers/Guru/DashboardController.php:19
 * @route '/guru'
 */
    const dashboardForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: dashboard.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Guru\DashboardController::dashboard
 * @see app/Http/Controllers/Guru/DashboardController.php:19
 * @route '/guru'
 */
        dashboardForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: dashboard.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Guru\DashboardController::dashboard
 * @see app/Http/Controllers/Guru/DashboardController.php:19
 * @route '/guru'
 */
        dashboardForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: dashboard.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    dashboard.form = dashboardForm
const guru = {
    dashboard: Object.assign(dashboard, dashboard),
participants: Object.assign(participants, participants),
exports: Object.assign(exports, exports),
}

export default guru