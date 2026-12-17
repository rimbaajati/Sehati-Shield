import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\BelajarController::index
 * @see app/Http/Controllers/BelajarController.php:21
 * @route '/belajar'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/belajar',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\BelajarController::index
 * @see app/Http/Controllers/BelajarController.php:21
 * @route '/belajar'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\BelajarController::index
 * @see app/Http/Controllers/BelajarController.php:21
 * @route '/belajar'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\BelajarController::index
 * @see app/Http/Controllers/BelajarController.php:21
 * @route '/belajar'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\BelajarController::index
 * @see app/Http/Controllers/BelajarController.php:21
 * @route '/belajar'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\BelajarController::index
 * @see app/Http/Controllers/BelajarController.php:21
 * @route '/belajar'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\BelajarController::index
 * @see app/Http/Controllers/BelajarController.php:21
 * @route '/belajar'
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
/**
* @see \App\Http\Controllers\BelajarController::show
 * @see app/Http/Controllers/BelajarController.php:47
 * @route '/belajar/{no}'
 */
export const show = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/belajar/{no}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\BelajarController::show
 * @see app/Http/Controllers/BelajarController.php:47
 * @route '/belajar/{no}'
 */
show.url = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { no: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    no: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        no: args.no,
                }

    return show.definition.url
            .replace('{no}', parsedArgs.no.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\BelajarController::show
 * @see app/Http/Controllers/BelajarController.php:47
 * @route '/belajar/{no}'
 */
show.get = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\BelajarController::show
 * @see app/Http/Controllers/BelajarController.php:47
 * @route '/belajar/{no}'
 */
show.head = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\BelajarController::show
 * @see app/Http/Controllers/BelajarController.php:47
 * @route '/belajar/{no}'
 */
    const showForm = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\BelajarController::show
 * @see app/Http/Controllers/BelajarController.php:47
 * @route '/belajar/{no}'
 */
        showForm.get = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\BelajarController::show
 * @see app/Http/Controllers/BelajarController.php:47
 * @route '/belajar/{no}'
 */
        showForm.head = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
/**
* @see \App\Http\Controllers\BelajarController::savePosition
 * @see app/Http/Controllers/BelajarController.php:60
 * @route '/belajar/{no}/posisi'
 */
export const savePosition = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: savePosition.url(args, options),
    method: 'put',
})

savePosition.definition = {
    methods: ["put"],
    url: '/belajar/{no}/posisi',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\BelajarController::savePosition
 * @see app/Http/Controllers/BelajarController.php:60
 * @route '/belajar/{no}/posisi'
 */
savePosition.url = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { no: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    no: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        no: args.no,
                }

    return savePosition.definition.url
            .replace('{no}', parsedArgs.no.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\BelajarController::savePosition
 * @see app/Http/Controllers/BelajarController.php:60
 * @route '/belajar/{no}/posisi'
 */
savePosition.put = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: savePosition.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\BelajarController::savePosition
 * @see app/Http/Controllers/BelajarController.php:60
 * @route '/belajar/{no}/posisi'
 */
    const savePositionForm = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: savePosition.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\BelajarController::savePosition
 * @see app/Http/Controllers/BelajarController.php:60
 * @route '/belajar/{no}/posisi'
 */
        savePositionForm.put = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: savePosition.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    savePosition.form = savePositionForm
const BelajarController = { index, show, savePosition }

export default BelajarController