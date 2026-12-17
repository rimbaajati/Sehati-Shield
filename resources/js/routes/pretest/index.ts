import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\AssessmentController::show
 * @see app/Http/Controllers/AssessmentController.php:19
 * @route '/pretest'
 */
export const show = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/pretest',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AssessmentController::show
 * @see app/Http/Controllers/AssessmentController.php:19
 * @route '/pretest'
 */
show.url = (options?: RouteQueryOptions) => {
    return show.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AssessmentController::show
 * @see app/Http/Controllers/AssessmentController.php:19
 * @route '/pretest'
 */
show.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AssessmentController::show
 * @see app/Http/Controllers/AssessmentController.php:19
 * @route '/pretest'
 */
show.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\AssessmentController::show
 * @see app/Http/Controllers/AssessmentController.php:19
 * @route '/pretest'
 */
    const showForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\AssessmentController::show
 * @see app/Http/Controllers/AssessmentController.php:19
 * @route '/pretest'
 */
        showForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\AssessmentController::show
 * @see app/Http/Controllers/AssessmentController.php:19
 * @route '/pretest'
 */
        showForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
/**
* @see \App\Http\Controllers\AssessmentController::answer
 * @see app/Http/Controllers/AssessmentController.php:30
 * @route '/pretest/jawaban'
 */
export const answer = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: answer.url(options),
    method: 'put',
})

answer.definition = {
    methods: ["put"],
    url: '/pretest/jawaban',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\AssessmentController::answer
 * @see app/Http/Controllers/AssessmentController.php:30
 * @route '/pretest/jawaban'
 */
answer.url = (options?: RouteQueryOptions) => {
    return answer.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AssessmentController::answer
 * @see app/Http/Controllers/AssessmentController.php:30
 * @route '/pretest/jawaban'
 */
answer.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: answer.url(options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\AssessmentController::answer
 * @see app/Http/Controllers/AssessmentController.php:30
 * @route '/pretest/jawaban'
 */
    const answerForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: answer.url({
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AssessmentController::answer
 * @see app/Http/Controllers/AssessmentController.php:30
 * @route '/pretest/jawaban'
 */
        answerForm.put = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: answer.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    answer.form = answerForm
/**
* @see \App\Http\Controllers\AssessmentController::submit
 * @see app/Http/Controllers/AssessmentController.php:48
 * @route '/pretest/kirim'
 */
export const submit = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submit.url(options),
    method: 'post',
})

submit.definition = {
    methods: ["post"],
    url: '/pretest/kirim',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\AssessmentController::submit
 * @see app/Http/Controllers/AssessmentController.php:48
 * @route '/pretest/kirim'
 */
submit.url = (options?: RouteQueryOptions) => {
    return submit.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AssessmentController::submit
 * @see app/Http/Controllers/AssessmentController.php:48
 * @route '/pretest/kirim'
 */
submit.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submit.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\AssessmentController::submit
 * @see app/Http/Controllers/AssessmentController.php:48
 * @route '/pretest/kirim'
 */
    const submitForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: submit.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\AssessmentController::submit
 * @see app/Http/Controllers/AssessmentController.php:48
 * @route '/pretest/kirim'
 */
        submitForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: submit.url(options),
            method: 'post',
        })
    
    submit.form = submitForm
/**
* @see \App\Http\Controllers\AssessmentController::completed
 * @see app/Http/Controllers/AssessmentController.php:61
 * @route '/pretest/selesai'
 */
export const completed = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: completed.url(options),
    method: 'get',
})

completed.definition = {
    methods: ["get","head"],
    url: '/pretest/selesai',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\AssessmentController::completed
 * @see app/Http/Controllers/AssessmentController.php:61
 * @route '/pretest/selesai'
 */
completed.url = (options?: RouteQueryOptions) => {
    return completed.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\AssessmentController::completed
 * @see app/Http/Controllers/AssessmentController.php:61
 * @route '/pretest/selesai'
 */
completed.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: completed.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\AssessmentController::completed
 * @see app/Http/Controllers/AssessmentController.php:61
 * @route '/pretest/selesai'
 */
completed.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: completed.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\AssessmentController::completed
 * @see app/Http/Controllers/AssessmentController.php:61
 * @route '/pretest/selesai'
 */
    const completedForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: completed.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\AssessmentController::completed
 * @see app/Http/Controllers/AssessmentController.php:61
 * @route '/pretest/selesai'
 */
        completedForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: completed.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\AssessmentController::completed
 * @see app/Http/Controllers/AssessmentController.php:61
 * @route '/pretest/selesai'
 */
        completedForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: completed.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    completed.form = completedForm
const pretest = {
    show: Object.assign(show, show),
answer: Object.assign(answer, answer),
submit: Object.assign(submit, submit),
completed: Object.assign(completed, completed),
}

export default pretest