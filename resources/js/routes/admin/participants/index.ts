import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Admin\ParticipantController::index
 * @see app/Http/Controllers/Admin/ParticipantController.php:29
 * @route '/admin/peserta'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/admin/peserta',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\ParticipantController::index
 * @see app/Http/Controllers/Admin/ParticipantController.php:29
 * @route '/admin/peserta'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ParticipantController::index
 * @see app/Http/Controllers/Admin/ParticipantController.php:29
 * @route '/admin/peserta'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\ParticipantController::index
 * @see app/Http/Controllers/Admin/ParticipantController.php:29
 * @route '/admin/peserta'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\ParticipantController::index
 * @see app/Http/Controllers/Admin/ParticipantController.php:29
 * @route '/admin/peserta'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\ParticipantController::index
 * @see app/Http/Controllers/Admin/ParticipantController.php:29
 * @route '/admin/peserta'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\ParticipantController::index
 * @see app/Http/Controllers/Admin/ParticipantController.php:29
 * @route '/admin/peserta'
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
* @see \App\Http\Controllers\Admin\ParticipantController::show
 * @see app/Http/Controllers/Admin/ParticipantController.php:116
 * @route '/admin/peserta/{user}'
 */
export const show = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/admin/peserta/{user}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Admin\ParticipantController::show
 * @see app/Http/Controllers/Admin/ParticipantController.php:116
 * @route '/admin/peserta/{user}'
 */
show.url = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { user: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { user: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    user: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        user: typeof args.user === 'object'
                ? args.user.id
                : args.user,
                }

    return show.definition.url
            .replace('{user}', parsedArgs.user.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ParticipantController::show
 * @see app/Http/Controllers/Admin/ParticipantController.php:116
 * @route '/admin/peserta/{user}'
 */
show.get = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Admin\ParticipantController::show
 * @see app/Http/Controllers/Admin/ParticipantController.php:116
 * @route '/admin/peserta/{user}'
 */
show.head = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Admin\ParticipantController::show
 * @see app/Http/Controllers/Admin/ParticipantController.php:116
 * @route '/admin/peserta/{user}'
 */
    const showForm = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Admin\ParticipantController::show
 * @see app/Http/Controllers/Admin/ParticipantController.php:116
 * @route '/admin/peserta/{user}'
 */
        showForm.get = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Admin\ParticipantController::show
 * @see app/Http/Controllers/Admin/ParticipantController.php:116
 * @route '/admin/peserta/{user}'
 */
        showForm.head = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Http\Controllers\Admin\ParticipantController::password
 * @see app/Http/Controllers/Admin/ParticipantController.php:183
 * @route '/admin/peserta/{user}/reset-kata-sandi'
 */
export const password = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: password.url(args, options),
    method: 'post',
})

password.definition = {
    methods: ["post"],
    url: '/admin/peserta/{user}/reset-kata-sandi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Admin\ParticipantController::password
 * @see app/Http/Controllers/Admin/ParticipantController.php:183
 * @route '/admin/peserta/{user}/reset-kata-sandi'
 */
password.url = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { user: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { user: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    user: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        user: typeof args.user === 'object'
                ? args.user.id
                : args.user,
                }

    return password.definition.url
            .replace('{user}', parsedArgs.user.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ParticipantController::password
 * @see app/Http/Controllers/Admin/ParticipantController.php:183
 * @route '/admin/peserta/{user}/reset-kata-sandi'
 */
password.post = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: password.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Admin\ParticipantController::password
 * @see app/Http/Controllers/Admin/ParticipantController.php:183
 * @route '/admin/peserta/{user}/reset-kata-sandi'
 */
    const passwordForm = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: password.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ParticipantController::password
 * @see app/Http/Controllers/Admin/ParticipantController.php:183
 * @route '/admin/peserta/{user}/reset-kata-sandi'
 */
        passwordForm.post = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: password.url(args, options),
            method: 'post',
        })
    
    password.form = passwordForm
/**
* @see \App\Http\Controllers\Admin\ParticipantController::destroy
 * @see app/Http/Controllers/Admin/ParticipantController.php:197
 * @route '/admin/peserta/{user}'
 */
export const destroy = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/admin/peserta/{user}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\Admin\ParticipantController::destroy
 * @see app/Http/Controllers/Admin/ParticipantController.php:197
 * @route '/admin/peserta/{user}'
 */
destroy.url = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { user: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { user: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    user: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        user: typeof args.user === 'object'
                ? args.user.id
                : args.user,
                }

    return destroy.definition.url
            .replace('{user}', parsedArgs.user.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Admin\ParticipantController::destroy
 * @see app/Http/Controllers/Admin/ParticipantController.php:197
 * @route '/admin/peserta/{user}'
 */
destroy.delete = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

    /**
* @see \App\Http\Controllers\Admin\ParticipantController::destroy
 * @see app/Http/Controllers/Admin/ParticipantController.php:197
 * @route '/admin/peserta/{user}'
 */
    const destroyForm = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroy.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'DELETE',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Admin\ParticipantController::destroy
 * @see app/Http/Controllers/Admin/ParticipantController.php:197
 * @route '/admin/peserta/{user}'
 */
        destroyForm.delete = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroy.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'DELETE',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    destroy.form = destroyForm
const participants = {
    index: Object.assign(index, index),
show: Object.assign(show, show),
password: Object.assign(password, password),
destroy: Object.assign(destroy, destroy),
}

export default participants