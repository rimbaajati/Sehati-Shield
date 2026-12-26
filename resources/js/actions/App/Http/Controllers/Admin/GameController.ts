import {
    queryParams,
    type RouteQueryOptions,
    type RouteDefinition,
    type RouteFormDefinition,
    applyUrlDefaults,
} from './../../../../../wayfinder';
/**
 * @see \App\Http\Controllers\Admin\GameController::index
 * @see app/Http/Controllers/Admin/GameController.php:32
 * @route '/admin/game'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});

index.definition = {
    methods: ['get', 'head'],
    url: '/admin/game',
} satisfies RouteDefinition<['get', 'head']>;

/**
 * @see \App\Http\Controllers\Admin\GameController::index
 * @see app/Http/Controllers/Admin/GameController.php:32
 * @route '/admin/game'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\GameController::index
 * @see app/Http/Controllers/Admin/GameController.php:32
 * @route '/admin/game'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\GameController::index
 * @see app/Http/Controllers/Admin/GameController.php:32
 * @route '/admin/game'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
});

/**
 * @see \App\Http\Controllers\Admin\GameController::index
 * @see app/Http/Controllers/Admin/GameController.php:32
 * @route '/admin/game'
 */
const indexForm = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
});

/**
 * @see \App\Http\Controllers\Admin\GameController::index
 * @see app/Http/Controllers/Admin/GameController.php:32
 * @route '/admin/game'
 */
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
});
/**
 * @see \App\Http\Controllers\Admin\GameController::index
 * @see app/Http/Controllers/Admin/GameController.php:32
 * @route '/admin/game'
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
 * @see \App\Http\Controllers\Admin\GameController::updateSettings
 * @see app/Http/Controllers/Admin/GameController.php:172
 * @route '/admin/game/pengaturan'
 */
export const updateSettings = (
    options?: RouteQueryOptions,
): RouteDefinition<'put'> => ({
    url: updateSettings.url(options),
    method: 'put',
});

updateSettings.definition = {
    methods: ['put'],
    url: '/admin/game/pengaturan',
} satisfies RouteDefinition<['put']>;

/**
 * @see \App\Http\Controllers\Admin\GameController::updateSettings
 * @see app/Http/Controllers/Admin/GameController.php:172
 * @route '/admin/game/pengaturan'
 */
updateSettings.url = (options?: RouteQueryOptions) => {
    return updateSettings.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\GameController::updateSettings
 * @see app/Http/Controllers/Admin/GameController.php:172
 * @route '/admin/game/pengaturan'
 */
updateSettings.put = (options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: updateSettings.url(options),
    method: 'put',
});

/**
 * @see \App\Http\Controllers\Admin\GameController::updateSettings
 * @see app/Http/Controllers/Admin/GameController.php:172
 * @route '/admin/game/pengaturan'
 */
const updateSettingsForm = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: updateSettings.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\GameController::updateSettings
 * @see app/Http/Controllers/Admin/GameController.php:172
 * @route '/admin/game/pengaturan'
 */
updateSettingsForm.put = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: updateSettings.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PUT',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'post',
});

updateSettings.form = updateSettingsForm;
/**
 * @see \App\Http\Controllers\Admin\GameController::storeItem
 * @see app/Http/Controllers/Admin/GameController.php:240
 * @route '/admin/game/item'
 */
export const storeItem = (
    options?: RouteQueryOptions,
): RouteDefinition<'post'> => ({
    url: storeItem.url(options),
    method: 'post',
});

storeItem.definition = {
    methods: ['post'],
    url: '/admin/game/item',
} satisfies RouteDefinition<['post']>;

/**
 * @see \App\Http\Controllers\Admin\GameController::storeItem
 * @see app/Http/Controllers/Admin/GameController.php:240
 * @route '/admin/game/item'
 */
storeItem.url = (options?: RouteQueryOptions) => {
    return storeItem.definition.url + queryParams(options);
};

/**
 * @see \App\Http\Controllers\Admin\GameController::storeItem
 * @see app/Http/Controllers/Admin/GameController.php:240
 * @route '/admin/game/item'
 */
storeItem.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeItem.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\GameController::storeItem
 * @see app/Http/Controllers/Admin/GameController.php:240
 * @route '/admin/game/item'
 */
const storeItemForm = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: storeItem.url(options),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\GameController::storeItem
 * @see app/Http/Controllers/Admin/GameController.php:240
 * @route '/admin/game/item'
 */
storeItemForm.post = (
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: storeItem.url(options),
    method: 'post',
});

storeItem.form = storeItemForm;
/**
 * @see \App\Http\Controllers\Admin\GameController::updateItem
 * @see app/Http/Controllers/Admin/GameController.php:259
 * @route '/admin/game/item/{item}'
 */
export const updateItem = (
    args:
        | { item: number | { id: number } }
        | [item: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updateItem.url(args, options),
    method: 'patch',
});

updateItem.definition = {
    methods: ['patch'],
    url: '/admin/game/item/{item}',
} satisfies RouteDefinition<['patch']>;

/**
 * @see \App\Http\Controllers\Admin\GameController::updateItem
 * @see app/Http/Controllers/Admin/GameController.php:259
 * @route '/admin/game/item/{item}'
 */
updateItem.url = (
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
        updateItem.definition.url
            .replace('{item}', parsedArgs.item.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\GameController::updateItem
 * @see app/Http/Controllers/Admin/GameController.php:259
 * @route '/admin/game/item/{item}'
 */
updateItem.patch = (
    args:
        | { item: number | { id: number } }
        | [item: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'patch'> => ({
    url: updateItem.url(args, options),
    method: 'patch',
});

/**
 * @see \App\Http\Controllers\Admin\GameController::updateItem
 * @see app/Http/Controllers/Admin/GameController.php:259
 * @route '/admin/game/item/{item}'
 */
const updateItemForm = (
    args:
        | { item: number | { id: number } }
        | [item: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: updateItem.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\GameController::updateItem
 * @see app/Http/Controllers/Admin/GameController.php:259
 * @route '/admin/game/item/{item}'
 */
updateItemForm.patch = (
    args:
        | { item: number | { id: number } }
        | [item: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: updateItem.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'post',
});

updateItem.form = updateItemForm;
/**
 * @see \App\Http\Controllers\Admin\GameController::destroyItem
 * @see app/Http/Controllers/Admin/GameController.php:278
 * @route '/admin/game/item/{item}'
 */
export const destroyItem = (
    args:
        | { item: number | { id: number } }
        | [item: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroyItem.url(args, options),
    method: 'delete',
});

destroyItem.definition = {
    methods: ['delete'],
    url: '/admin/game/item/{item}',
} satisfies RouteDefinition<['delete']>;

/**
 * @see \App\Http\Controllers\Admin\GameController::destroyItem
 * @see app/Http/Controllers/Admin/GameController.php:278
 * @route '/admin/game/item/{item}'
 */
destroyItem.url = (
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
        destroyItem.definition.url
            .replace('{item}', parsedArgs.item.toString())
            .replace(/\/+$/, '') + queryParams(options)
    );
};

/**
 * @see \App\Http\Controllers\Admin\GameController::destroyItem
 * @see app/Http/Controllers/Admin/GameController.php:278
 * @route '/admin/game/item/{item}'
 */
destroyItem.delete = (
    args:
        | { item: number | { id: number } }
        | [item: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteDefinition<'delete'> => ({
    url: destroyItem.url(args, options),
    method: 'delete',
});

/**
 * @see \App\Http\Controllers\Admin\GameController::destroyItem
 * @see app/Http/Controllers/Admin/GameController.php:278
 * @route '/admin/game/item/{item}'
 */
const destroyItemForm = (
    args:
        | { item: number | { id: number } }
        | [item: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: destroyItem.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'post',
});

/**
 * @see \App\Http\Controllers\Admin\GameController::destroyItem
 * @see app/Http/Controllers/Admin/GameController.php:278
 * @route '/admin/game/item/{item}'
 */
destroyItemForm.delete = (
    args:
        | { item: number | { id: number } }
        | [item: number | { id: number }]
        | number
        | { id: number },
    options?: RouteQueryOptions,
): RouteFormDefinition<'post'> => ({
    action: destroyItem.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        },
    }),
    method: 'post',
});

destroyItem.form = destroyItemForm;
const GameController = {
    index,
    updateSettings,
    storeItem,
    updateItem,
    destroyItem,
};

export default GameController;
