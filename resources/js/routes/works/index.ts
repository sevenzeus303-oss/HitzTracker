import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\WorkController::index
* @see app/Http/Controllers/WorkController.php:19
* @route '/karya'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/karya',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\WorkController::index
* @see app/Http/Controllers/WorkController.php:19
* @route '/karya'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\WorkController::index
* @see app/Http/Controllers/WorkController.php:19
* @route '/karya'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\WorkController::index
* @see app/Http/Controllers/WorkController.php:19
* @route '/karya'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\WorkController::index
* @see app/Http/Controllers/WorkController.php:19
* @route '/karya'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\WorkController::index
* @see app/Http/Controllers/WorkController.php:19
* @route '/karya'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\WorkController::index
* @see app/Http/Controllers/WorkController.php:19
* @route '/karya'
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
* @see \App\Http\Controllers\WorkController::create
* @see app/Http/Controllers/WorkController.php:107
* @route '/karya/tambah'
*/
export const create = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

create.definition = {
    methods: ["get","head"],
    url: '/karya/tambah',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\WorkController::create
* @see app/Http/Controllers/WorkController.php:107
* @route '/karya/tambah'
*/
create.url = (options?: RouteQueryOptions) => {
    return create.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\WorkController::create
* @see app/Http/Controllers/WorkController.php:107
* @route '/karya/tambah'
*/
create.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: create.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\WorkController::create
* @see app/Http/Controllers/WorkController.php:107
* @route '/karya/tambah'
*/
create.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: create.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\WorkController::create
* @see app/Http/Controllers/WorkController.php:107
* @route '/karya/tambah'
*/
const createForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\WorkController::create
* @see app/Http/Controllers/WorkController.php:107
* @route '/karya/tambah'
*/
createForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\WorkController::create
* @see app/Http/Controllers/WorkController.php:107
* @route '/karya/tambah'
*/
createForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: create.url({
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'HEAD',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'get',
})

create.form = createForm

/**
* @see \App\Http\Controllers\WorkController::store
* @see app/Http/Controllers/WorkController.php:135
* @route '/karya'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/karya',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\WorkController::store
* @see app/Http/Controllers/WorkController.php:135
* @route '/karya'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\WorkController::store
* @see app/Http/Controllers/WorkController.php:135
* @route '/karya'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\WorkController::store
* @see app/Http/Controllers/WorkController.php:135
* @route '/karya'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\WorkController::store
* @see app/Http/Controllers/WorkController.php:135
* @route '/karya'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \App\Http\Controllers\WorkController::destroy
* @see app/Http/Controllers/WorkController.php:164
* @route '/karya/{work}'
*/
export const destroy = (args: { work: number | { id: number } } | [work: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

destroy.definition = {
    methods: ["delete"],
    url: '/karya/{work}',
} satisfies RouteDefinition<["delete"]>

/**
* @see \App\Http\Controllers\WorkController::destroy
* @see app/Http/Controllers/WorkController.php:164
* @route '/karya/{work}'
*/
destroy.url = (args: { work: number | { id: number } } | [work: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { work: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { work: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            work: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        work: typeof args.work === 'object'
        ? args.work.id
        : args.work,
    }

    return destroy.definition.url
            .replace('{work}', parsedArgs.work.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\WorkController::destroy
* @see app/Http/Controllers/WorkController.php:164
* @route '/karya/{work}'
*/
destroy.delete = (args: { work: number | { id: number } } | [work: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'delete'> => ({
    url: destroy.url(args, options),
    method: 'delete',
})

/**
* @see \App\Http\Controllers\WorkController::destroy
* @see app/Http/Controllers/WorkController.php:164
* @route '/karya/{work}'
*/
const destroyForm = (args: { work: number | { id: number } } | [work: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\WorkController::destroy
* @see app/Http/Controllers/WorkController.php:164
* @route '/karya/{work}'
*/
destroyForm.delete = (args: { work: number | { id: number } } | [work: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: destroy.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'DELETE',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

destroy.form = destroyForm

/**
* @see \App\Http\Controllers\WorkController::status
* @see app/Http/Controllers/WorkController.php:183
* @route '/karya/{work}/status'
*/
export const status = (args: { work: number | { id: number } } | [work: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: status.url(args, options),
    method: 'patch',
})

status.definition = {
    methods: ["patch"],
    url: '/karya/{work}/status',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\WorkController::status
* @see app/Http/Controllers/WorkController.php:183
* @route '/karya/{work}/status'
*/
status.url = (args: { work: number | { id: number } } | [work: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { work: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { work: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            work: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        work: typeof args.work === 'object'
        ? args.work.id
        : args.work,
    }

    return status.definition.url
            .replace('{work}', parsedArgs.work.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\WorkController::status
* @see app/Http/Controllers/WorkController.php:183
* @route '/karya/{work}/status'
*/
status.patch = (args: { work: number | { id: number } } | [work: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: status.url(args, options),
    method: 'patch',
})

/**
* @see \App\Http\Controllers\WorkController::status
* @see app/Http/Controllers/WorkController.php:183
* @route '/karya/{work}/status'
*/
const statusForm = (args: { work: number | { id: number } } | [work: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: status.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\WorkController::status
* @see app/Http/Controllers/WorkController.php:183
* @route '/karya/{work}/status'
*/
statusForm.patch = (args: { work: number | { id: number } } | [work: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: status.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

status.form = statusForm

const works = {
    index: Object.assign(index, index),
    create: Object.assign(create, create),
    store: Object.assign(store, store),
    destroy: Object.assign(destroy, destroy),
    status: Object.assign(status, status),
}

export default works