import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Admin\SchoolClassController::index
 * @see app/Http/Controllers/Admin/SchoolClassController.php:22
 * @route '/admin/kelas'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/admin/kelas',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\SchoolClassController::index
 * @see app/Http/Controllers/Admin/SchoolClassController.php:22
 * @route '/admin/kelas'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\SchoolClassController::index
 * @see app/Http/Controllers/Admin/SchoolClassController.php:22
 * @route '/admin/kelas'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\SchoolClassController::index
 * @see app/Http/Controllers/Admin/SchoolClassController.php:22
 * @route '/admin/kelas'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\SchoolClassController::index
 * @see app/Http/Controllers/Admin/SchoolClassController.php:22
 * @route '/admin/kelas'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\SchoolClassController::index
 * @see app/Http/Controllers/Admin/SchoolClassController.php:22
 * @route '/admin/kelas'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\SchoolClassController::index
 * @see app/Http/Controllers/Admin/SchoolClassController.php:22
 * @route '/admin/kelas'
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
* @see \App\Http\Controllers\Admin\SchoolClassController::store
 * @see app/Http/Controllers/Admin/SchoolClassController.php:57
 * @route '/admin/kelas'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/admin/kelas',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\SchoolClassController::store
 * @see app/Http/Controllers/Admin/SchoolClassController.php:57
 * @route '/admin/kelas'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\SchoolClassController::store
 * @see app/Http/Controllers/Admin/SchoolClassController.php:57
 * @route '/admin/kelas'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\SchoolClassController::store
 * @see app/Http/Controllers/Admin/SchoolClassController.php:57
 * @route '/admin/kelas'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\SchoolClassController::store
 * @see app/Http/Controllers/Admin/SchoolClassController.php:57
 * @route '/admin/kelas'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Admin\SchoolClassController::update
 * @see app/Http/Controllers/Admin/SchoolClassController.php:79
 * @route '/admin/kelas/{class}'
 */
export const update = (args: { class: number | { id: number } } | [classParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

update.definition = {
    methods: ["patch"],
    url: '/admin/kelas/{class}',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\Admin\SchoolClassController::update
 * @see app/Http/Controllers/Admin/SchoolClassController.php:79
 * @route '/admin/kelas/{class}'
 */
update.url = (args: { class: number | { id: number } } | [classParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { class: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { class: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    class: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        class: typeof args.class === 'object'
                ? args.class.id
                : args.class,
                }

    return update.definition.url
            .replace('{class}', parsedArgs.class.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\SchoolClassController::update
 * @see app/Http/Controllers/Admin/SchoolClassController.php:79
 * @route '/admin/kelas/{class}'
 */
update.patch = (args: { class: number | { id: number } } | [classParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\Admin\SchoolClassController::update
 * @see app/Http/Controllers/Admin/SchoolClassController.php:79
 * @route '/admin/kelas/{class}'
 */
    const updateForm = (args: { class: number | { id: number } } | [classParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PATCH',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\SchoolClassController::update
 * @see app/Http/Controllers/Admin/SchoolClassController.php:79
 * @route '/admin/kelas/{class}'
 */
        updateForm.patch = (args: { class: number | { id: number } } | [classParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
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
* @see \App\Http\Controllers\Admin\SchoolClassController::destroy
 * @see app/Http/Controllers/Admin/SchoolClassController.php:94
 * @route '/admin/kelas/{class}'
 */
export const destroy = (args: { class: number | { id: number } } | [classParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/admin/kelas/{class}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Admin\SchoolClassController::destroy
 * @see app/Http/Controllers/Admin/SchoolClassController.php:94
 * @route '/admin/kelas/{class}'
 */
destroy.url = (args: { class: number | { id: number } } | [classParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { class: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { class: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    class: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        class: typeof args.class === 'object'
                ? args.class.id
                : args.class,
                }

    return destroy.definition.url
            .replace('{class}', parsedArgs.class.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\SchoolClassController::destroy
 * @see app/Http/Controllers/Admin/SchoolClassController.php:94
 * @route '/admin/kelas/{class}'
 */
destroy.delete = (args: { class: number | { id: number } } | [classParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Admin\SchoolClassController::destroy
 * @see app/Http/Controllers/Admin/SchoolClassController.php:94
 * @route '/admin/kelas/{class}'
 */
    const destroyForm = (args: { class: number | { id: number } } | [classParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\SchoolClassController::destroy
 * @see app/Http/Controllers/Admin/SchoolClassController.php:94
 * @route '/admin/kelas/{class}'
 */
        destroyForm.delete = (args: { class: number | { id: number } } | [classParam: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
const classes = {
    index: Object.assign(index, index),
store: Object.assign(store, store),
update: Object.assign(update, update),
destroy: Object.assign(destroy, destroy),
}

export default classes