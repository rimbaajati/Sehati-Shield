import {
    queryParams,
    type RouteQueryOptions,
    type RouteDefinition,
    type RouteFormDefinition,
    applyUrlDefaults,
} from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\ContentCrudController::store
 * @see app/Http/Controllers/Admin/ContentCrudController.php:92
 * @route '/admin/konten/modul/{module}/kartu'
 */
export const store = (
    args:
        | { module: number | { id: number } }
        | [module: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/konten/modul/{module}/kartu',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\ContentCrudController::store
 * @see app/Http/Controllers/Admin/ContentCrudController.php:92
 * @route '/admin/konten/modul/{module}/kartu'
 */
store.url = (
    args:
        | { module: number | { id: number } }
        | [module: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { module: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { module: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            module: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        module: typeof args.module === 'object' ? args.module.id : args.module,
    };

    return (
        store.definition.url
            .replace('{module}', parsedArgs.module.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\ContentCrudController::store
 * @see app/Http/Controllers/Admin/ContentCrudController.php:92
 * @route '/admin/konten/modul/{module}/kartu'
 */
store.post = (
    args:
        | { module: number | { id: number } }
        | [module: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\ContentCrudController::store
 * @see app/Http/Controllers/Admin/ContentCrudController.php:92
 * @route '/admin/konten/modul/{module}/kartu'
 */
const storeForm = (
    args:
        | { module: number | { id: number } }
        | [module: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: store.url(args, options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\ContentCrudController::store
 * @see app/Http/Controllers/Admin/ContentCrudController.php:92
 * @route '/admin/konten/modul/{module}/kartu'
 */
storeForm.post = (
    args:
        | { module: number | { id: number } }
        | [module: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: store.url(args, options),
    method: 'post',
});

store.form = storeForm;
/**
 * @see \App\Http\Controllers\Admin\ContentCrudController::update
 * @see app/Http/Controllers/Admin/ContentCrudController.php:104
 * @route '/admin/konten/kartu/{card}'
 */
export const update = (
    args:
        | { card: number | { id: number } }
        | [card: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
});

update.definition = {
    methods: ['patch'],
    url: '/admin/konten/kartu/{card}',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Admin\ContentCrudController::update
 * @see app/Http/Controllers/Admin/ContentCrudController.php:104
 * @route '/admin/konten/kartu/{card}'
 */
update.url = (
    args:
        | { card: number | { id: number } }
        | [card: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { card: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { card: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            card: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        card: typeof args.card === 'object' ? args.card.id : args.card,
    };

    return (
        update.definition.url
            .replace('{card}', parsedArgs.card.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\ContentCrudController::update
 * @see app/Http/Controllers/Admin/ContentCrudController.php:104
 * @route '/admin/konten/kartu/{card}'
 */
update.patch = (
    args:
        | { card: number | { id: number } }
        | [card: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Admin\ContentCrudController::update
 * @see app/Http/Controllers/Admin/ContentCrudController.php:104
 * @route '/admin/konten/kartu/{card}'
 */
const updateForm = (
    args:
        | { card: number | { id: number } }
        | [card: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\ContentCrudController::update
 * @see app/Http/Controllers/Admin/ContentCrudController.php:104
 * @route '/admin/konten/kartu/{card}'
 */
updateForm.patch = (
    args:
        | { card: number | { id: number } }
        | [card: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: update.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'post',
});

update.form = updateForm;
/**
 * @see \App\Http\Controllers\Admin\ContentCrudController::destroy
 * @see app/Http/Controllers/Admin/ContentCrudController.php:116
 * @route '/admin/konten/kartu/{card}'
 */
export const destroy = (
    args:
        | { card: number | { id: number } }
        | [card: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/konten/kartu/{card}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\ContentCrudController::destroy
 * @see app/Http/Controllers/Admin/ContentCrudController.php:116
 * @route '/admin/konten/kartu/{card}'
 */
destroy.url = (
    args:
        | { card: number | { id: number } }
        | [card: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { card: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { card: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            card: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        card: typeof args.card === 'object' ? args.card.id : args.card,
    };

    return (
        destroy.definition.url
            .replace('{card}', parsedArgs.card.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\ContentCrudController::destroy
 * @see app/Http/Controllers/Admin/ContentCrudController.php:116
 * @route '/admin/konten/kartu/{card}'
 */
destroy.delete = (
    args:
        | { card: number | { id: number } }
        | [card: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Admin\ContentCrudController::destroy
 * @see app/Http/Controllers/Admin/ContentCrudController.php:116
 * @route '/admin/konten/kartu/{card}'
 */
const destroyForm = (
    args:
        | { card: number | { id: number } }
        | [card: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\ContentCrudController::destroy
 * @see app/Http/Controllers/Admin/ContentCrudController.php:116
 * @route '/admin/konten/kartu/{card}'
 */
destroyForm.delete = (
    args:
        | { card: number | { id: number } }
        | [card: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'post',
});

destroy.form = destroyForm;
const cards = {
    store: Object.assign(store, store),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
};

export default cards;
