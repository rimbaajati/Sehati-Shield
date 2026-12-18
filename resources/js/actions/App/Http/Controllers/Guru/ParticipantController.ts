import {
    queryParams,
    type RouteQueryOptions,
    type RouteDefinition,
    type RouteFormDefinition,
    applyUrlDefaults,
} from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Guru\ParticipantController::index
 * @see app/Http/Controllers/Guru/ParticipantController.php:35
 * @route '/guru/peserta'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/guru/peserta',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Guru\ParticipantController::index
 * @see app/Http/Controllers/Guru/ParticipantController.php:35
 * @route '/guru/peserta'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Guru\ParticipantController::index
 * @see app/Http/Controllers/Guru/ParticipantController.php:35
 * @route '/guru/peserta'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Guru\ParticipantController::index
 * @see app/Http/Controllers/Guru/ParticipantController.php:35
 * @route '/guru/peserta'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Guru\ParticipantController::index
 * @see app/Http/Controllers/Guru/ParticipantController.php:35
 * @route '/guru/peserta'
 */
const indexForm = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Guru\ParticipantController::index
 * @see app/Http/Controllers/Guru/ParticipantController.php:35
 * @route '/guru/peserta'
 */
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Guru\ParticipantController::index
 * @see app/Http/Controllers/Guru/ParticipantController.php:35
 * @route '/guru/peserta'
 */
indexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'get',
});

index.form = indexForm;
/**
 * @see \App\Http\Controllers\Guru\ParticipantController::show
 * @see app/Http/Controllers/Guru/ParticipantController.php:128
 * @route '/guru/peserta/{user}'
 */
export const show = (
    args:
        | { user: number | { id: number } }
        | [user: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});

show.definition = {
    methods: ['get', 'head'],
    url: '/guru/peserta/{user}',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Guru\ParticipantController::show
 * @see app/Http/Controllers/Guru/ParticipantController.php:128
 * @route '/guru/peserta/{user}'
 */
show.url = (
    args:
        | { user: number | { id: number } }
        | [user: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { user: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { user: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            user: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        user: typeof args.user === 'object' ? args.user.id : args.user,
    };

    return (
        show.definition.url
            .replace('{user}', parsedArgs.user.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Guru\ParticipantController::show
 * @see app/Http/Controllers/Guru/ParticipantController.php:128
 * @route '/guru/peserta/{user}'
 */
show.get = (
    args:
        | { user: number | { id: number } }
        | [user: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Guru\ParticipantController::show
 * @see app/Http/Controllers/Guru/ParticipantController.php:128
 * @route '/guru/peserta/{user}'
 */
show.head = (
    args:
        | { user: number | { id: number } }
        | [user: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Guru\ParticipantController::show
 * @see app/Http/Controllers/Guru/ParticipantController.php:128
 * @route '/guru/peserta/{user}'
 */
const showForm = (
    args:
        | { user: number | { id: number } }
        | [user: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Guru\ParticipantController::show
 * @see app/Http/Controllers/Guru/ParticipantController.php:128
 * @route '/guru/peserta/{user}'
 */
showForm.get = (
    args:
        | { user: number | { id: number } }
        | [user: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: show.url(args, options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Guru\ParticipantController::show
 * @see app/Http/Controllers/Guru/ParticipantController.php:128
 * @route '/guru/peserta/{user}'
 */
showForm.head = (
    args:
        | { user: number | { id: number } }
        | [user: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: show.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'get',
});

show.form = showForm;
/**
 * @see \App\Http\Controllers\Guru\ParticipantController::resetPassword
 * @see app/Http/Controllers/Guru/ParticipantController.php:188
 * @route '/guru/peserta/{user}/reset-kata-sandi'
 */
export const resetPassword = (
    args:
        | { user: number | { id: number } }
        | [user: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: resetPassword.url(args, options),
    method: 'post',
});

resetPassword.definition = {
    methods: ['post'],
    url: '/guru/peserta/{user}/reset-kata-sandi',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Guru\ParticipantController::resetPassword
 * @see app/Http/Controllers/Guru/ParticipantController.php:188
 * @route '/guru/peserta/{user}/reset-kata-sandi'
 */
resetPassword.url = (
    args:
        | { user: number | { id: number } }
        | [user: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { user: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { user: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            user: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        user: typeof args.user === 'object' ? args.user.id : args.user,
    };

    return (
        resetPassword.definition.url
            .replace('{user}', parsedArgs.user.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Guru\ParticipantController::resetPassword
 * @see app/Http/Controllers/Guru/ParticipantController.php:188
 * @route '/guru/peserta/{user}/reset-kata-sandi'
 */
resetPassword.post = (
    args:
        | { user: number | { id: number } }
        | [user: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: resetPassword.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Guru\ParticipantController::resetPassword
 * @see app/Http/Controllers/Guru/ParticipantController.php:188
 * @route '/guru/peserta/{user}/reset-kata-sandi'
 */
const resetPasswordForm = (
    args:
        | { user: number | { id: number } }
        | [user: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: resetPassword.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Guru\ParticipantController::resetPassword
 * @see app/Http/Controllers/Guru/ParticipantController.php:188
 * @route '/guru/peserta/{user}/reset-kata-sandi'
 */
resetPasswordForm.post = (
    args:
        | { user: number | { id: number } }
        | [user: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: resetPassword.url(args, options),
    method: 'post',
});

resetPassword.form = resetPasswordForm;
const ParticipantController = { index, show, resetPassword };

export default ParticipantController;
