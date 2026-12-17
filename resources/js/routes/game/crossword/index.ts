import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\GameController::fill
 * @see app/Http/Controllers/GameController.php:107
 * @route '/game/crossword/isi'
 */
export const fill = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: fill.url(options),
    method: 'put',
})

fill.definition = {
    methods: ["put"],
    url: '/game/crossword/isi',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\GameController::fill
 * @see app/Http/Controllers/GameController.php:107
 * @route '/game/crossword/isi'
 */
fill.url = (options?: RouteQueryOptions) => {
    return fill.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\GameController::fill
 * @see app/Http/Controllers/GameController.php:107
 * @route '/game/crossword/isi'
 */
fill.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: fill.url(options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\GameController::fill
 * @see app/Http/Controllers/GameController.php:107
 * @route '/game/crossword/isi'
 */
    const fillForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: fill.url({
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\GameController::fill
 * @see app/Http/Controllers/GameController.php:107
 * @route '/game/crossword/isi'
 */
        fillForm.put = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: fill.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    fill.form = fillForm
/**
* @see \App\Http\Controllers\GameController::check
 * @see app/Http/Controllers/GameController.php:120
 * @route '/game/crossword/periksa'
 */
export const check = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: check.url(options),
    method: 'post',
})

check.definition = {
    methods: ["post"],
    url: '/game/crossword/periksa',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\GameController::check
 * @see app/Http/Controllers/GameController.php:120
 * @route '/game/crossword/periksa'
 */
check.url = (options?: RouteQueryOptions) => {
    return check.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\GameController::check
 * @see app/Http/Controllers/GameController.php:120
 * @route '/game/crossword/periksa'
 */
check.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: check.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\GameController::check
 * @see app/Http/Controllers/GameController.php:120
 * @route '/game/crossword/periksa'
 */
    const checkForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: check.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\GameController::check
 * @see app/Http/Controllers/GameController.php:120
 * @route '/game/crossword/periksa'
 */
        checkForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: check.url(options),
            method: 'post',
        })
    
    check.form = checkForm
/**
* @see \App\Http\Controllers\GameController::hint
 * @see app/Http/Controllers/GameController.php:136
 * @route '/game/crossword/hint'
 */
export const hint = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: hint.url(options),
    method: 'post',
})

hint.definition = {
    methods: ["post"],
    url: '/game/crossword/hint',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\GameController::hint
 * @see app/Http/Controllers/GameController.php:136
 * @route '/game/crossword/hint'
 */
hint.url = (options?: RouteQueryOptions) => {
    return hint.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\GameController::hint
 * @see app/Http/Controllers/GameController.php:136
 * @route '/game/crossword/hint'
 */
hint.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: hint.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\GameController::hint
 * @see app/Http/Controllers/GameController.php:136
 * @route '/game/crossword/hint'
 */
    const hintForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: hint.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\GameController::hint
 * @see app/Http/Controllers/GameController.php:136
 * @route '/game/crossword/hint'
 */
        hintForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: hint.url(options),
            method: 'post',
        })
    
    hint.form = hintForm
/**
* @see \App\Http\Controllers\GameController::reveal
 * @see app/Http/Controllers/GameController.php:148
 * @route '/game/crossword/ungkap'
 */
export const reveal = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reveal.url(options),
    method: 'post',
})

reveal.definition = {
    methods: ["post"],
    url: '/game/crossword/ungkap',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\GameController::reveal
 * @see app/Http/Controllers/GameController.php:148
 * @route '/game/crossword/ungkap'
 */
reveal.url = (options?: RouteQueryOptions) => {
    return reveal.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\GameController::reveal
 * @see app/Http/Controllers/GameController.php:148
 * @route '/game/crossword/ungkap'
 */
reveal.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reveal.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\GameController::reveal
 * @see app/Http/Controllers/GameController.php:148
 * @route '/game/crossword/ungkap'
 */
    const revealForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: reveal.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\GameController::reveal
 * @see app/Http/Controllers/GameController.php:148
 * @route '/game/crossword/ungkap'
 */
        revealForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: reveal.url(options),
            method: 'post',
        })
    
    reveal.form = revealForm
/**
* @see \App\Http\Controllers\GameController::reset
 * @see app/Http/Controllers/GameController.php:163
 * @route '/game/crossword/ulangi'
 */
export const reset = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reset.url(options),
    method: 'post',
})

reset.definition = {
    methods: ["post"],
    url: '/game/crossword/ulangi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\GameController::reset
 * @see app/Http/Controllers/GameController.php:163
 * @route '/game/crossword/ulangi'
 */
reset.url = (options?: RouteQueryOptions) => {
    return reset.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\GameController::reset
 * @see app/Http/Controllers/GameController.php:163
 * @route '/game/crossword/ulangi'
 */
reset.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: reset.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\GameController::reset
 * @see app/Http/Controllers/GameController.php:163
 * @route '/game/crossword/ulangi'
 */
    const resetForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: reset.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\GameController::reset
 * @see app/Http/Controllers/GameController.php:163
 * @route '/game/crossword/ulangi'
 */
        resetForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: reset.url(options),
            method: 'post',
        })
    
    reset.form = resetForm
const crossword = {
    fill: Object.assign(fill, fill),
check: Object.assign(check, check),
hint: Object.assign(hint, hint),
reveal: Object.assign(reveal, reveal),
reset: Object.assign(reset, reset),
}

export default crossword