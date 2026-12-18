import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\TtsController::index
 * @see app/Http/Controllers/TtsController.php:31
 * @route '/tts'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/tts',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\TtsController::index
 * @see app/Http/Controllers/TtsController.php:31
 * @route '/tts'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\TtsController::index
 * @see app/Http/Controllers/TtsController.php:31
 * @route '/tts'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\TtsController::index
 * @see app/Http/Controllers/TtsController.php:31
 * @route '/tts'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\TtsController::index
 * @see app/Http/Controllers/TtsController.php:31
 * @route '/tts'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\TtsController::index
 * @see app/Http/Controllers/TtsController.php:31
 * @route '/tts'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\TtsController::index
 * @see app/Http/Controllers/TtsController.php:31
 * @route '/tts'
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
* @see \App\Http\Controllers\TtsController::show
 * @see app/Http/Controllers/TtsController.php:47
 * @route '/tts/{no}'
 */
export const show = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/tts/{no}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\TtsController::show
 * @see app/Http/Controllers/TtsController.php:47
 * @route '/tts/{no}'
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
* @see \App\Http\Controllers\TtsController::show
 * @see app/Http/Controllers/TtsController.php:47
 * @route '/tts/{no}'
 */
show.get = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\TtsController::show
 * @see app/Http/Controllers/TtsController.php:47
 * @route '/tts/{no}'
 */
show.head = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\TtsController::show
 * @see app/Http/Controllers/TtsController.php:47
 * @route '/tts/{no}'
 */
    const showForm = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\TtsController::show
 * @see app/Http/Controllers/TtsController.php:47
 * @route '/tts/{no}'
 */
        showForm.get = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\TtsController::show
 * @see app/Http/Controllers/TtsController.php:47
 * @route '/tts/{no}'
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
* @see \App\Http\Controllers\TtsController::fill
 * @see app/Http/Controllers/TtsController.php:73
 * @route '/tts/{no}/isi'
 */
export const fill = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: fill.url(args, options),
    method: 'put',
})

fill.definition = {
    methods: ["put"],
    url: '/tts/{no}/isi',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\TtsController::fill
 * @see app/Http/Controllers/TtsController.php:73
 * @route '/tts/{no}/isi'
 */
fill.url = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return fill.definition.url
            .replace('{no}', parsedArgs.no.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\TtsController::fill
 * @see app/Http/Controllers/TtsController.php:73
 * @route '/tts/{no}/isi'
 */
fill.put = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: fill.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\TtsController::fill
 * @see app/Http/Controllers/TtsController.php:73
 * @route '/tts/{no}/isi'
 */
    const fillForm = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: fill.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\TtsController::fill
 * @see app/Http/Controllers/TtsController.php:73
 * @route '/tts/{no}/isi'
 */
        fillForm.put = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: fill.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    fill.form = fillForm
/**
* @see \App\Http\Controllers\TtsController::check
 * @see app/Http/Controllers/TtsController.php:101
 * @route '/tts/{no}/periksa'
 */
export const check = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: check.url(args, options),
    method: 'post',
})

check.definition = {
    methods: ["post"],
    url: '/tts/{no}/periksa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\TtsController::check
 * @see app/Http/Controllers/TtsController.php:101
 * @route '/tts/{no}/periksa'
 */
check.url = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return check.definition.url
            .replace('{no}', parsedArgs.no.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\TtsController::check
 * @see app/Http/Controllers/TtsController.php:101
 * @route '/tts/{no}/periksa'
 */
check.post = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: check.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\TtsController::check
 * @see app/Http/Controllers/TtsController.php:101
 * @route '/tts/{no}/periksa'
 */
    const checkForm = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: check.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\TtsController::check
 * @see app/Http/Controllers/TtsController.php:101
 * @route '/tts/{no}/periksa'
 */
        checkForm.post = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: check.url(args, options),
            method: 'post',
        })
    
    check.form = checkForm
/**
* @see \App\Http\Controllers\TtsController::hint
 * @see app/Http/Controllers/TtsController.php:130
 * @route '/tts/{no}/hint'
 */
export const hint = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: hint.url(args, options),
    method: 'post',
})

hint.definition = {
    methods: ["post"],
    url: '/tts/{no}/hint',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\TtsController::hint
 * @see app/Http/Controllers/TtsController.php:130
 * @route '/tts/{no}/hint'
 */
hint.url = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return hint.definition.url
            .replace('{no}', parsedArgs.no.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\TtsController::hint
 * @see app/Http/Controllers/TtsController.php:130
 * @route '/tts/{no}/hint'
 */
hint.post = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: hint.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\TtsController::hint
 * @see app/Http/Controllers/TtsController.php:130
 * @route '/tts/{no}/hint'
 */
    const hintForm = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: hint.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\TtsController::hint
 * @see app/Http/Controllers/TtsController.php:130
 * @route '/tts/{no}/hint'
 */
        hintForm.post = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: hint.url(args, options),
            method: 'post',
        })
    
    hint.form = hintForm
/**
* @see \App\Http\Controllers\TtsController::reveal
 * @see app/Http/Controllers/TtsController.php:154
 * @route '/tts/{no}/ungkap'
 */
export const reveal = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reveal.url(args, options),
    method: 'post',
})

reveal.definition = {
    methods: ["post"],
    url: '/tts/{no}/ungkap',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\TtsController::reveal
 * @see app/Http/Controllers/TtsController.php:154
 * @route '/tts/{no}/ungkap'
 */
reveal.url = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return reveal.definition.url
            .replace('{no}', parsedArgs.no.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\TtsController::reveal
 * @see app/Http/Controllers/TtsController.php:154
 * @route '/tts/{no}/ungkap'
 */
reveal.post = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reveal.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\TtsController::reveal
 * @see app/Http/Controllers/TtsController.php:154
 * @route '/tts/{no}/ungkap'
 */
    const revealForm = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: reveal.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\TtsController::reveal
 * @see app/Http/Controllers/TtsController.php:154
 * @route '/tts/{no}/ungkap'
 */
        revealForm.post = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: reveal.url(args, options),
            method: 'post',
        })
    
    reveal.form = revealForm
/**
* @see \App\Http\Controllers\TtsController::reset
 * @see app/Http/Controllers/TtsController.php:169
 * @route '/tts/{no}/ulangi'
 */
export const reset = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reset.url(args, options),
    method: 'post',
})

reset.definition = {
    methods: ["post"],
    url: '/tts/{no}/ulangi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\TtsController::reset
 * @see app/Http/Controllers/TtsController.php:169
 * @route '/tts/{no}/ulangi'
 */
reset.url = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return reset.definition.url
            .replace('{no}', parsedArgs.no.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\TtsController::reset
 * @see app/Http/Controllers/TtsController.php:169
 * @route '/tts/{no}/ulangi'
 */
reset.post = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reset.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\TtsController::reset
 * @see app/Http/Controllers/TtsController.php:169
 * @route '/tts/{no}/ulangi'
 */
    const resetForm = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: reset.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\TtsController::reset
 * @see app/Http/Controllers/TtsController.php:169
 * @route '/tts/{no}/ulangi'
 */
        resetForm.post = (args: { no: string | number } | [no: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: reset.url(args, options),
            method: 'post',
        })
    
    reset.form = resetForm
const tts = {
    index: Object.assign(index, index),
show: Object.assign(show, show),
fill: Object.assign(fill, fill),
check: Object.assign(check, check),
hint: Object.assign(hint, hint),
reveal: Object.assign(reveal, reveal),
reset: Object.assign(reset, reset),
}

export default tts