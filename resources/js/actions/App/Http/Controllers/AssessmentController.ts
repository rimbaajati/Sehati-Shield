import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\AssessmentController::show
 * @see app/Http/Controllers/AssessmentController.php:19
 * @route '/pretest'
 */
const showfefae0e227070212fb9d72613d2b3d23 = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showfefae0e227070212fb9d72613d2b3d23.url(options),
    method: 'get',
})

showfefae0e227070212fb9d72613d2b3d23.definition = {
    methods: ["get","head"],
    url: '/pretest',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AssessmentController::show
 * @see app/Http/Controllers/AssessmentController.php:19
 * @route '/pretest'
 */
showfefae0e227070212fb9d72613d2b3d23.url = (options?: RouteQueryOptions) => {
    return showfefae0e227070212fb9d72613d2b3d23.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AssessmentController::show
 * @see app/Http/Controllers/AssessmentController.php:19
 * @route '/pretest'
 */
showfefae0e227070212fb9d72613d2b3d23.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showfefae0e227070212fb9d72613d2b3d23.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AssessmentController::show
 * @see app/Http/Controllers/AssessmentController.php:19
 * @route '/pretest'
 */
showfefae0e227070212fb9d72613d2b3d23.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showfefae0e227070212fb9d72613d2b3d23.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\AssessmentController::show
 * @see app/Http/Controllers/AssessmentController.php:19
 * @route '/pretest'
 */
    const showfefae0e227070212fb9d72613d2b3d23Form = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: showfefae0e227070212fb9d72613d2b3d23.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\AssessmentController::show
 * @see app/Http/Controllers/AssessmentController.php:19
 * @route '/pretest'
 */
        showfefae0e227070212fb9d72613d2b3d23Form.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showfefae0e227070212fb9d72613d2b3d23.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\AssessmentController::show
 * @see app/Http/Controllers/AssessmentController.php:19
 * @route '/pretest'
 */
        showfefae0e227070212fb9d72613d2b3d23Form.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showfefae0e227070212fb9d72613d2b3d23.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    showfefae0e227070212fb9d72613d2b3d23.form = showfefae0e227070212fb9d72613d2b3d23Form
    /**
* @see \App\Http\Controllers\AssessmentController::show
 * @see app/Http/Controllers/AssessmentController.php:19
 * @route '/posttest'
 */
const showaca252e58594638fd9293235c8a7fa9c = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showaca252e58594638fd9293235c8a7fa9c.url(options),
    method: 'get',
})

showaca252e58594638fd9293235c8a7fa9c.definition = {
    methods: ["get","head"],
    url: '/posttest',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AssessmentController::show
 * @see app/Http/Controllers/AssessmentController.php:19
 * @route '/posttest'
 */
showaca252e58594638fd9293235c8a7fa9c.url = (options?: RouteQueryOptions) => {
    return showaca252e58594638fd9293235c8a7fa9c.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AssessmentController::show
 * @see app/Http/Controllers/AssessmentController.php:19
 * @route '/posttest'
 */
showaca252e58594638fd9293235c8a7fa9c.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: showaca252e58594638fd9293235c8a7fa9c.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AssessmentController::show
 * @see app/Http/Controllers/AssessmentController.php:19
 * @route '/posttest'
 */
showaca252e58594638fd9293235c8a7fa9c.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: showaca252e58594638fd9293235c8a7fa9c.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\AssessmentController::show
 * @see app/Http/Controllers/AssessmentController.php:19
 * @route '/posttest'
 */
    const showaca252e58594638fd9293235c8a7fa9cForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: showaca252e58594638fd9293235c8a7fa9c.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\AssessmentController::show
 * @see app/Http/Controllers/AssessmentController.php:19
 * @route '/posttest'
 */
        showaca252e58594638fd9293235c8a7fa9cForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showaca252e58594638fd9293235c8a7fa9c.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\AssessmentController::show
 * @see app/Http/Controllers/AssessmentController.php:19
 * @route '/posttest'
 */
        showaca252e58594638fd9293235c8a7fa9cForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: showaca252e58594638fd9293235c8a7fa9c.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    showaca252e58594638fd9293235c8a7fa9c.form = showaca252e58594638fd9293235c8a7fa9cForm

/**
* Multiple routes resolve to \App\Http\Controllers\AssessmentController::show, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `show['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
export const show = {
    '/pretest': showfefae0e227070212fb9d72613d2b3d23,
    '/posttest': showaca252e58594638fd9293235c8a7fa9c,
}

/**
* @see \App\Http\Controllers\AssessmentController::saveAnswer
 * @see app/Http/Controllers/AssessmentController.php:30
 * @route '/pretest/jawaban'
 */
const saveAnswer7e1bdea8509672c63a84439aec48c2af = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: saveAnswer7e1bdea8509672c63a84439aec48c2af.url(options),
    method: 'put',
})

saveAnswer7e1bdea8509672c63a84439aec48c2af.definition = {
    methods: ["put"],
    url: '/pretest/jawaban',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\AssessmentController::saveAnswer
 * @see app/Http/Controllers/AssessmentController.php:30
 * @route '/pretest/jawaban'
 */
saveAnswer7e1bdea8509672c63a84439aec48c2af.url = (options?: RouteQueryOptions) => {
    return saveAnswer7e1bdea8509672c63a84439aec48c2af.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AssessmentController::saveAnswer
 * @see app/Http/Controllers/AssessmentController.php:30
 * @route '/pretest/jawaban'
 */
saveAnswer7e1bdea8509672c63a84439aec48c2af.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: saveAnswer7e1bdea8509672c63a84439aec48c2af.url(options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\AssessmentController::saveAnswer
 * @see app/Http/Controllers/AssessmentController.php:30
 * @route '/pretest/jawaban'
 */
    const saveAnswer7e1bdea8509672c63a84439aec48c2afForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: saveAnswer7e1bdea8509672c63a84439aec48c2af.url({
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AssessmentController::saveAnswer
 * @see app/Http/Controllers/AssessmentController.php:30
 * @route '/pretest/jawaban'
 */
        saveAnswer7e1bdea8509672c63a84439aec48c2afForm.put = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: saveAnswer7e1bdea8509672c63a84439aec48c2af.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    saveAnswer7e1bdea8509672c63a84439aec48c2af.form = saveAnswer7e1bdea8509672c63a84439aec48c2afForm
    /**
* @see \App\Http\Controllers\AssessmentController::saveAnswer
 * @see app/Http/Controllers/AssessmentController.php:30
 * @route '/posttest/jawaban'
 */
const saveAnswer739babcd0d4fc52146d53cc71d9d5d9c = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: saveAnswer739babcd0d4fc52146d53cc71d9d5d9c.url(options),
    method: 'put',
})

saveAnswer739babcd0d4fc52146d53cc71d9d5d9c.definition = {
    methods: ["put"],
    url: '/posttest/jawaban',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\AssessmentController::saveAnswer
 * @see app/Http/Controllers/AssessmentController.php:30
 * @route '/posttest/jawaban'
 */
saveAnswer739babcd0d4fc52146d53cc71d9d5d9c.url = (options?: RouteQueryOptions) => {
    return saveAnswer739babcd0d4fc52146d53cc71d9d5d9c.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AssessmentController::saveAnswer
 * @see app/Http/Controllers/AssessmentController.php:30
 * @route '/posttest/jawaban'
 */
saveAnswer739babcd0d4fc52146d53cc71d9d5d9c.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: saveAnswer739babcd0d4fc52146d53cc71d9d5d9c.url(options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\AssessmentController::saveAnswer
 * @see app/Http/Controllers/AssessmentController.php:30
 * @route '/posttest/jawaban'
 */
    const saveAnswer739babcd0d4fc52146d53cc71d9d5d9cForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: saveAnswer739babcd0d4fc52146d53cc71d9d5d9c.url({
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AssessmentController::saveAnswer
 * @see app/Http/Controllers/AssessmentController.php:30
 * @route '/posttest/jawaban'
 */
        saveAnswer739babcd0d4fc52146d53cc71d9d5d9cForm.put = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: saveAnswer739babcd0d4fc52146d53cc71d9d5d9c.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    saveAnswer739babcd0d4fc52146d53cc71d9d5d9c.form = saveAnswer739babcd0d4fc52146d53cc71d9d5d9cForm

/**
* Multiple routes resolve to \App\Http\Controllers\AssessmentController::saveAnswer, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `saveAnswer['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
export const saveAnswer = {
    '/pretest/jawaban': saveAnswer7e1bdea8509672c63a84439aec48c2af,
    '/posttest/jawaban': saveAnswer739babcd0d4fc52146d53cc71d9d5d9c,
}

/**
* @see \App\Http\Controllers\AssessmentController::submit
 * @see app/Http/Controllers/AssessmentController.php:48
 * @route '/pretest/kirim'
 */
const submit43cd93354ef19c3b727033bf595d3262 = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submit43cd93354ef19c3b727033bf595d3262.url(options),
    method: 'post',
})

submit43cd93354ef19c3b727033bf595d3262.definition = {
    methods: ["post"],
    url: '/pretest/kirim',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AssessmentController::submit
 * @see app/Http/Controllers/AssessmentController.php:48
 * @route '/pretest/kirim'
 */
submit43cd93354ef19c3b727033bf595d3262.url = (options?: RouteQueryOptions) => {
    return submit43cd93354ef19c3b727033bf595d3262.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AssessmentController::submit
 * @see app/Http/Controllers/AssessmentController.php:48
 * @route '/pretest/kirim'
 */
submit43cd93354ef19c3b727033bf595d3262.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submit43cd93354ef19c3b727033bf595d3262.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\AssessmentController::submit
 * @see app/Http/Controllers/AssessmentController.php:48
 * @route '/pretest/kirim'
 */
    const submit43cd93354ef19c3b727033bf595d3262Form = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: submit43cd93354ef19c3b727033bf595d3262.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AssessmentController::submit
 * @see app/Http/Controllers/AssessmentController.php:48
 * @route '/pretest/kirim'
 */
        submit43cd93354ef19c3b727033bf595d3262Form.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: submit43cd93354ef19c3b727033bf595d3262.url(options),
            method: 'post',
        })
    
    submit43cd93354ef19c3b727033bf595d3262.form = submit43cd93354ef19c3b727033bf595d3262Form
    /**
* @see \App\Http\Controllers\AssessmentController::submit
 * @see app/Http/Controllers/AssessmentController.php:48
 * @route '/posttest/kirim'
 */
const submit3b07bffd9065070e612d8fd00c4e192e = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submit3b07bffd9065070e612d8fd00c4e192e.url(options),
    method: 'post',
})

submit3b07bffd9065070e612d8fd00c4e192e.definition = {
    methods: ["post"],
    url: '/posttest/kirim',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AssessmentController::submit
 * @see app/Http/Controllers/AssessmentController.php:48
 * @route '/posttest/kirim'
 */
submit3b07bffd9065070e612d8fd00c4e192e.url = (options?: RouteQueryOptions) => {
    return submit3b07bffd9065070e612d8fd00c4e192e.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AssessmentController::submit
 * @see app/Http/Controllers/AssessmentController.php:48
 * @route '/posttest/kirim'
 */
submit3b07bffd9065070e612d8fd00c4e192e.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submit3b07bffd9065070e612d8fd00c4e192e.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\AssessmentController::submit
 * @see app/Http/Controllers/AssessmentController.php:48
 * @route '/posttest/kirim'
 */
    const submit3b07bffd9065070e612d8fd00c4e192eForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: submit3b07bffd9065070e612d8fd00c4e192e.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AssessmentController::submit
 * @see app/Http/Controllers/AssessmentController.php:48
 * @route '/posttest/kirim'
 */
        submit3b07bffd9065070e612d8fd00c4e192eForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: submit3b07bffd9065070e612d8fd00c4e192e.url(options),
            method: 'post',
        })
    
    submit3b07bffd9065070e612d8fd00c4e192e.form = submit3b07bffd9065070e612d8fd00c4e192eForm

/**
* Multiple routes resolve to \App\Http\Controllers\AssessmentController::submit, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `submit['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
export const submit = {
    '/pretest/kirim': submit43cd93354ef19c3b727033bf595d3262,
    '/posttest/kirim': submit3b07bffd9065070e612d8fd00c4e192e,
}

/**
* @see \App\Http\Controllers\AssessmentController::completed
 * @see app/Http/Controllers/AssessmentController.php:61
 * @route '/pretest/selesai'
 */
const completed3b34d429604b5e0ec0b2546595bf2ebe = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: completed3b34d429604b5e0ec0b2546595bf2ebe.url(options),
    method: 'get',
})

completed3b34d429604b5e0ec0b2546595bf2ebe.definition = {
    methods: ["get","head"],
    url: '/pretest/selesai',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AssessmentController::completed
 * @see app/Http/Controllers/AssessmentController.php:61
 * @route '/pretest/selesai'
 */
completed3b34d429604b5e0ec0b2546595bf2ebe.url = (options?: RouteQueryOptions) => {
    return completed3b34d429604b5e0ec0b2546595bf2ebe.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AssessmentController::completed
 * @see app/Http/Controllers/AssessmentController.php:61
 * @route '/pretest/selesai'
 */
completed3b34d429604b5e0ec0b2546595bf2ebe.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: completed3b34d429604b5e0ec0b2546595bf2ebe.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AssessmentController::completed
 * @see app/Http/Controllers/AssessmentController.php:61
 * @route '/pretest/selesai'
 */
completed3b34d429604b5e0ec0b2546595bf2ebe.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: completed3b34d429604b5e0ec0b2546595bf2ebe.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\AssessmentController::completed
 * @see app/Http/Controllers/AssessmentController.php:61
 * @route '/pretest/selesai'
 */
    const completed3b34d429604b5e0ec0b2546595bf2ebeForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: completed3b34d429604b5e0ec0b2546595bf2ebe.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\AssessmentController::completed
 * @see app/Http/Controllers/AssessmentController.php:61
 * @route '/pretest/selesai'
 */
        completed3b34d429604b5e0ec0b2546595bf2ebeForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: completed3b34d429604b5e0ec0b2546595bf2ebe.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\AssessmentController::completed
 * @see app/Http/Controllers/AssessmentController.php:61
 * @route '/pretest/selesai'
 */
        completed3b34d429604b5e0ec0b2546595bf2ebeForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: completed3b34d429604b5e0ec0b2546595bf2ebe.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    completed3b34d429604b5e0ec0b2546595bf2ebe.form = completed3b34d429604b5e0ec0b2546595bf2ebeForm
    /**
* @see \App\Http\Controllers\AssessmentController::completed
 * @see app/Http/Controllers/AssessmentController.php:61
 * @route '/posttest/selesai'
 */
const completed82826fc2c884809e4e35e5fdaeb547ec = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: completed82826fc2c884809e4e35e5fdaeb547ec.url(options),
    method: 'get',
})

completed82826fc2c884809e4e35e5fdaeb547ec.definition = {
    methods: ["get","head"],
    url: '/posttest/selesai',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AssessmentController::completed
 * @see app/Http/Controllers/AssessmentController.php:61
 * @route '/posttest/selesai'
 */
completed82826fc2c884809e4e35e5fdaeb547ec.url = (options?: RouteQueryOptions) => {
    return completed82826fc2c884809e4e35e5fdaeb547ec.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AssessmentController::completed
 * @see app/Http/Controllers/AssessmentController.php:61
 * @route '/posttest/selesai'
 */
completed82826fc2c884809e4e35e5fdaeb547ec.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: completed82826fc2c884809e4e35e5fdaeb547ec.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AssessmentController::completed
 * @see app/Http/Controllers/AssessmentController.php:61
 * @route '/posttest/selesai'
 */
completed82826fc2c884809e4e35e5fdaeb547ec.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: completed82826fc2c884809e4e35e5fdaeb547ec.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\AssessmentController::completed
 * @see app/Http/Controllers/AssessmentController.php:61
 * @route '/posttest/selesai'
 */
    const completed82826fc2c884809e4e35e5fdaeb547ecForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: completed82826fc2c884809e4e35e5fdaeb547ec.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\AssessmentController::completed
 * @see app/Http/Controllers/AssessmentController.php:61
 * @route '/posttest/selesai'
 */
        completed82826fc2c884809e4e35e5fdaeb547ecForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: completed82826fc2c884809e4e35e5fdaeb547ec.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\AssessmentController::completed
 * @see app/Http/Controllers/AssessmentController.php:61
 * @route '/posttest/selesai'
 */
        completed82826fc2c884809e4e35e5fdaeb547ecForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: completed82826fc2c884809e4e35e5fdaeb547ec.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    completed82826fc2c884809e4e35e5fdaeb547ec.form = completed82826fc2c884809e4e35e5fdaeb547ecForm

/**
* Multiple routes resolve to \App\Http\Controllers\AssessmentController::completed, so this export is a
* dictionary keyed by URI rather than a callable, with the verbs prefixed where two routes share a URI.
* Call a specific route with `completed['<key>'](...)`, or import the route by name from your
* generated `routes/` directory.
*/
export const completed = {
    '/pretest/selesai': completed3b34d429604b5e0ec0b2546595bf2ebe,
    '/posttest/selesai': completed82826fc2c884809e4e35e5fdaeb547ec,
}

const AssessmentController = { show, saveAnswer, submit, completed }

export default AssessmentController