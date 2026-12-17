import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Admin\ContentController::index
 * @see app/Http/Controllers/Admin/ContentController.php:73
 * @route '/admin/konten/kuis'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/admin/konten/kuis',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\ContentController::index
 * @see app/Http/Controllers/Admin/ContentController.php:73
 * @route '/admin/konten/kuis'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ContentController::index
 * @see app/Http/Controllers/Admin/ContentController.php:73
 * @route '/admin/konten/kuis'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\ContentController::index
 * @see app/Http/Controllers/Admin/ContentController.php:73
 * @route '/admin/konten/kuis'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\ContentController::index
 * @see app/Http/Controllers/Admin/ContentController.php:73
 * @route '/admin/konten/kuis'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\ContentController::index
 * @see app/Http/Controllers/Admin/ContentController.php:73
 * @route '/admin/konten/kuis'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\ContentController::index
 * @see app/Http/Controllers/Admin/ContentController.php:73
 * @route '/admin/konten/kuis'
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
const quiz = {
    index: Object.assign(index, index),
}

export default quiz