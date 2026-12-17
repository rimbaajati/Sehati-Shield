import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Admin\ContentController::index
 * @see app/Http/Controllers/Admin/ContentController.php:95
 * @route '/admin/konten/instrumen'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/admin/konten/instrumen',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\ContentController::index
 * @see app/Http/Controllers/Admin/ContentController.php:95
 * @route '/admin/konten/instrumen'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentController::index
 * @see app/Http/Controllers/Admin/ContentController.php:95
 * @route '/admin/konten/instrumen'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\ContentController::index
 * @see app/Http/Controllers/Admin/ContentController.php:95
 * @route '/admin/konten/instrumen'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\ContentController::index
 * @see app/Http/Controllers/Admin/ContentController.php:95
 * @route '/admin/konten/instrumen'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentController::index
 * @see app/Http/Controllers/Admin/ContentController.php:95
 * @route '/admin/konten/instrumen'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\ContentController::index
 * @see app/Http/Controllers/Admin/ContentController.php:95
 * @route '/admin/konten/instrumen'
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
const instruments = {
    index: Object.assign(index, index),
}

export default instruments