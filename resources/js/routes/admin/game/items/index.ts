import {
    queryParams,
    type RouteQueryOptions,
    type RouteDefinition,
    type RouteFormDefinition,
    applyUrlDefaults,
} from './../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\GameController::store
 * @see app/Http/Controllers/Admin/GameController.php:240
 * @route '/admin/game/item'
 */
export const store = (
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

store.definition = {
    methods: ['post'],
    url: '/admin/game/item',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\GameController::store
 * @see app/Http/Controllers/Admin/GameController.php:240
 * @route '/admin/game/item'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\GameController::store
 * @see app/Http/Controllers/Admin/GameController.php:240
 * @route '/admin/game/item'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\GameController::store
 * @see app/Http/Controllers/Admin/GameController.php:240
 * @route '/admin/game/item'
 */
const storeForm = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\GameController::store
 * @see app/Http/Controllers/Admin/GameController.php:240
 * @route '/admin/game/item'
 */
storeForm.post = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
});

store.form = storeForm;
/**
 * @see \App\Http\Controllers\Admin\GameController::update
 * @see app/Http/Controllers/Admin/GameController.php:259
 * @route '/admin/game/item/{item}'
 */
export const update = (
    args:
        | { item: number | { id: number } }
        | [item: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
});

update.definition = {
    methods: ['patch'],
    url: '/admin/game/item/{item}',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Admin\GameController::update
 * @see app/Http/Controllers/Admin/GameController.php:259
 * @route '/admin/game/item/{item}'
 */
update.url = (
    args:
        | { item: number | { id: number } }
        | [item: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { item: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { item: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            item: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        item: typeof args.item === 'object' ? args.item.id : args.item,
    };

    return (
        update.definition.url
            .replace('{item}', parsedArgs.item.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\GameController::update
 * @see app/Http/Controllers/Admin/GameController.php:259
 * @route '/admin/game/item/{item}'
 */
update.patch = (
    args:
        | { item: number | { id: number } }
        | [item: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: update.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Admin\GameController::update
 * @see app/Http/Controllers/Admin/GameController.php:259
 * @route '/admin/game/item/{item}'
 */
const updateForm = (
    args:
        | { item: number | { id: number } }
        | [item: number | { id: number }]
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
 * @see \App\Http\Controllers\Admin\GameController::update
 * @see app/Http/Controllers/Admin/GameController.php:259
 * @route '/admin/game/item/{item}'
 */
updateForm.patch = (
    args:
        | { item: number | { id: number } }
        | [item: number | { id: number }]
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
 * @see \App\Http\Controllers\Admin\GameController::destroy
 * @see app/Http/Controllers/Admin/GameController.php:278
 * @route '/admin/game/item/{item}'
 */
export const destroy = (
    args:
        | { item: number | { id: number } }
        | [item: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

destroy.definition = {
    methods: ['delete'],
    url: '/admin/game/item/{item}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\GameController::destroy
 * @see app/Http/Controllers/Admin/GameController.php:278
 * @route '/admin/game/item/{item}'
 */
destroy.url = (
    args:
        | { item: number | { id: number } }
        | [item: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { item: args };
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { item: args.id };
    }

    if (Array.isArray(args)) {
        args = {
            item: args[0],
        };
    }

    args = applyUrlDefaults(args);

    const parsedArgs = {
        item: typeof args.item === 'object' ? args.item.id : args.item,
    };

    return (
        destroy.definition.url
            .replace('{item}', parsedArgs.item.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\GameController::destroy
 * @see app/Http/Controllers/Admin/GameController.php:278
 * @route '/admin/game/item/{item}'
 */
destroy.delete = (
    args:
        | { item: number | { id: number } }
        | [item: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Admin\GameController::destroy
 * @see app/Http/Controllers/Admin/GameController.php:278
 * @route '/admin/game/item/{item}'
 */
const destroyForm = (
    args:
        | { item: number | { id: number } }
        | [item: number | { id: number }]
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
 * @see \App\Http\Controllers\Admin\GameController::destroy
 * @see app/Http/Controllers/Admin/GameController.php:278
 * @route '/admin/game/item/{item}'
 */
destroyForm.delete = (
    args:
        | { item: number | { id: number } }
        | [item: number | { id: number }]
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
const items = {
    store: Object.assign(store, store),
    update: Object.assign(update, update),
    destroy: Object.assign(destroy, destroy),
};

export default items;
