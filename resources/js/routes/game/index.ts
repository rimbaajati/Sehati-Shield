import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
import crosswordC35433 from './crossword'
/**
* @see \App\Http\Controllers\GameController::index
 * @see app/Http/Controllers/GameController.php:42
 * @route '/game'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/game',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\GameController::index
 * @see app/Http/Controllers/GameController.php:42
 * @route '/game'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\GameController::index
 * @see app/Http/Controllers/GameController.php:42
 * @route '/game'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\GameController::index
 * @see app/Http/Controllers/GameController.php:42
 * @route '/game'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\GameController::index
 * @see app/Http/Controllers/GameController.php:42
 * @route '/game'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\GameController::index
 * @see app/Http/Controllers/GameController.php:42
 * @route '/game'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\GameController::index
 * @see app/Http/Controllers/GameController.php:42
 * @route '/game'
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
* @see \App\Http\Controllers\GameController::crossword
 * @see app/Http/Controllers/GameController.php:91
 * @route '/game/crossword'
 */
export const crossword = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: crossword.url(options),
    method: 'get',
})

crossword.definition = {
    methods: ["get","head"],
    url: '/game/crossword',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\GameController::crossword
 * @see app/Http/Controllers/GameController.php:91
 * @route '/game/crossword'
 */
crossword.url = (options?: RouteQueryOptions) => {
    return crossword.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\GameController::crossword
 * @see app/Http/Controllers/GameController.php:91
 * @route '/game/crossword'
 */
crossword.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: crossword.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\GameController::crossword
 * @see app/Http/Controllers/GameController.php:91
 * @route '/game/crossword'
 */
crossword.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: crossword.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\GameController::crossword
 * @see app/Http/Controllers/GameController.php:91
 * @route '/game/crossword'
 */
    const crosswordForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: crossword.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\GameController::crossword
 * @see app/Http/Controllers/GameController.php:91
 * @route '/game/crossword'
 */
        crosswordForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: crossword.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\GameController::crossword
 * @see app/Http/Controllers/GameController.php:91
 * @route '/game/crossword'
 */
        crosswordForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: crossword.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    crossword.form = crosswordForm
/**
* @see \App\Http\Controllers\GameController::mythFact
 * @see app/Http/Controllers/GameController.php:181
 * @route '/game/mitos-fakta'
 */
export const mythFact = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: mythFact.url(options),
    method: 'get',
})

mythFact.definition = {
    methods: ["get","head"],
    url: '/game/mitos-fakta',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\GameController::mythFact
 * @see app/Http/Controllers/GameController.php:181
 * @route '/game/mitos-fakta'
 */
mythFact.url = (options?: RouteQueryOptions) => {
    return mythFact.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\GameController::mythFact
 * @see app/Http/Controllers/GameController.php:181
 * @route '/game/mitos-fakta'
 */
mythFact.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: mythFact.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\GameController::mythFact
 * @see app/Http/Controllers/GameController.php:181
 * @route '/game/mitos-fakta'
 */
mythFact.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: mythFact.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\GameController::mythFact
 * @see app/Http/Controllers/GameController.php:181
 * @route '/game/mitos-fakta'
 */
    const mythFactForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: mythFact.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\GameController::mythFact
 * @see app/Http/Controllers/GameController.php:181
 * @route '/game/mitos-fakta'
 */
        mythFactForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: mythFact.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\GameController::mythFact
 * @see app/Http/Controllers/GameController.php:181
 * @route '/game/mitos-fakta'
 */
        mythFactForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: mythFact.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    mythFact.form = mythFactForm
/**
* @see \App\Http\Controllers\GameController::memoryMatch
 * @see app/Http/Controllers/GameController.php:198
 * @route '/game/cocokkan-kartu'
 */
export const memoryMatch = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: memoryMatch.url(options),
    method: 'get',
})

memoryMatch.definition = {
    methods: ["get","head"],
    url: '/game/cocokkan-kartu',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\GameController::memoryMatch
 * @see app/Http/Controllers/GameController.php:198
 * @route '/game/cocokkan-kartu'
 */
memoryMatch.url = (options?: RouteQueryOptions) => {
    return memoryMatch.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\GameController::memoryMatch
 * @see app/Http/Controllers/GameController.php:198
 * @route '/game/cocokkan-kartu'
 */
memoryMatch.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: memoryMatch.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\GameController::memoryMatch
 * @see app/Http/Controllers/GameController.php:198
 * @route '/game/cocokkan-kartu'
 */
memoryMatch.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: memoryMatch.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\GameController::memoryMatch
 * @see app/Http/Controllers/GameController.php:198
 * @route '/game/cocokkan-kartu'
 */
    const memoryMatchForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: memoryMatch.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\GameController::memoryMatch
 * @see app/Http/Controllers/GameController.php:198
 * @route '/game/cocokkan-kartu'
 */
        memoryMatchForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: memoryMatch.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\GameController::memoryMatch
 * @see app/Http/Controllers/GameController.php:198
 * @route '/game/cocokkan-kartu'
 */
        memoryMatchForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: memoryMatch.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    memoryMatch.form = memoryMatchForm
/**
* @see \App\Http\Controllers\GameController::healthyShield
 * @see app/Http/Controllers/GameController.php:215
 * @route '/game/perisai-sehat'
 */
export const healthyShield = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: healthyShield.url(options),
    method: 'get',
})

healthyShield.definition = {
    methods: ["get","head"],
    url: '/game/perisai-sehat',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\GameController::healthyShield
 * @see app/Http/Controllers/GameController.php:215
 * @route '/game/perisai-sehat'
 */
healthyShield.url = (options?: RouteQueryOptions) => {
    return healthyShield.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\GameController::healthyShield
 * @see app/Http/Controllers/GameController.php:215
 * @route '/game/perisai-sehat'
 */
healthyShield.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: healthyShield.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\GameController::healthyShield
 * @see app/Http/Controllers/GameController.php:215
 * @route '/game/perisai-sehat'
 */
healthyShield.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: healthyShield.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\GameController::healthyShield
 * @see app/Http/Controllers/GameController.php:215
 * @route '/game/perisai-sehat'
 */
    const healthyShieldForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: healthyShield.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\GameController::healthyShield
 * @see app/Http/Controllers/GameController.php:215
 * @route '/game/perisai-sehat'
 */
        healthyShieldForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: healthyShield.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\GameController::healthyShield
 * @see app/Http/Controllers/GameController.php:215
 * @route '/game/perisai-sehat'
 */
        healthyShieldForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: healthyShield.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    healthyShield.form = healthyShieldForm
/**
* @see \App\Http\Controllers\GameController::complete
 * @see app/Http/Controllers/GameController.php:232
 * @route '/game/{gameType}/selesai'
 */
export const complete = (args: { gameType: string | number } | [gameType: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: complete.url(args, options),
    method: 'post',
})

complete.definition = {
    methods: ["post"],
    url: '/game/{gameType}/selesai',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\GameController::complete
 * @see app/Http/Controllers/GameController.php:232
 * @route '/game/{gameType}/selesai'
 */
complete.url = (args: { gameType: string | number } | [gameType: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { gameType: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    gameType: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        gameType: args.gameType,
                }

    return complete.definition.url
            .replace('{gameType}', parsedArgs.gameType.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\GameController::complete
 * @see app/Http/Controllers/GameController.php:232
 * @route '/game/{gameType}/selesai'
 */
complete.post = (args: { gameType: string | number } | [gameType: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: complete.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\GameController::complete
 * @see app/Http/Controllers/GameController.php:232
 * @route '/game/{gameType}/selesai'
 */
    const completeForm = (args: { gameType: string | number } | [gameType: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: complete.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\GameController::complete
 * @see app/Http/Controllers/GameController.php:232
 * @route '/game/{gameType}/selesai'
 */
        completeForm.post = (args: { gameType: string | number } | [gameType: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: complete.url(args, options),
            method: 'post',
        })
    
    complete.form = completeForm
const game = {
    index: Object.assign(index, index),
crossword: Object.assign(crossword, crosswordC35433),
mythFact: Object.assign(mythFact, mythFact),
memoryMatch: Object.assign(memoryMatch, memoryMatch),
healthyShield: Object.assign(healthyShield, healthyShield),
complete: Object.assign(complete, complete),
}

export default game