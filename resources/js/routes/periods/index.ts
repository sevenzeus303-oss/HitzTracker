import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \App\Http\Controllers\PeriodController::index
* @see app/Http/Controllers/PeriodController.php:14
* @route '/periode'
*/
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/periode',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\PeriodController::index
* @see app/Http/Controllers/PeriodController.php:14
* @route '/periode'
*/
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\PeriodController::index
* @see app/Http/Controllers/PeriodController.php:14
* @route '/periode'
*/
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\PeriodController::index
* @see app/Http/Controllers/PeriodController.php:14
* @route '/periode'
*/
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

/**
* @see \App\Http\Controllers\PeriodController::index
* @see app/Http/Controllers/PeriodController.php:14
* @route '/periode'
*/
const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\PeriodController::index
* @see app/Http/Controllers/PeriodController.php:14
* @route '/periode'
*/
indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
    action: index.url(options),
    method: 'get',
})

/**
* @see \App\Http\Controllers\PeriodController::index
* @see app/Http/Controllers/PeriodController.php:14
* @route '/periode'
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
* @see \App\Http\Controllers\PeriodController::store
* @see app/Http/Controllers/PeriodController.php:38
* @route '/periode'
*/
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/periode',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\PeriodController::store
* @see app/Http/Controllers/PeriodController.php:38
* @route '/periode'
*/
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\PeriodController::store
* @see app/Http/Controllers/PeriodController.php:38
* @route '/periode'
*/
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\PeriodController::store
* @see app/Http/Controllers/PeriodController.php:38
* @route '/periode'
*/
const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

/**
* @see \App\Http\Controllers\PeriodController::store
* @see app/Http/Controllers/PeriodController.php:38
* @route '/periode'
*/
storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: store.url(options),
    method: 'post',
})

store.form = storeForm

/**
* @see \App\Http\Controllers\PeriodController::activate
* @see app/Http/Controllers/PeriodController.php:64
* @route '/periode/{period}/aktifkan'
*/
export const activate = (args: { period: number | { id: number } } | [period: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: activate.url(args, options),
    method: 'patch',
})

activate.definition = {
    methods: ["patch"],
    url: '/periode/{period}/aktifkan',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\PeriodController::activate
* @see app/Http/Controllers/PeriodController.php:64
* @route '/periode/{period}/aktifkan'
*/
activate.url = (args: { period: number | { id: number } } | [period: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { period: args }
    }

    if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
        args = { period: args.id }
    }

    if (Array.isArray(args)) {
        args = {
            period: args[0],
        }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
        period: typeof args.period === 'object'
        ? args.period.id
        : args.period,
    }

    return activate.definition.url
            .replace('{period}', parsedArgs.period.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\PeriodController::activate
* @see app/Http/Controllers/PeriodController.php:64
* @route '/periode/{period}/aktifkan'
*/
activate.patch = (args: { period: number | { id: number } } | [period: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: activate.url(args, options),
    method: 'patch',
})

/**
* @see \App\Http\Controllers\PeriodController::activate
* @see app/Http/Controllers/PeriodController.php:64
* @route '/periode/{period}/aktifkan'
*/
const activateForm = (args: { period: number | { id: number } } | [period: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: activate.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

/**
* @see \App\Http\Controllers\PeriodController::activate
* @see app/Http/Controllers/PeriodController.php:64
* @route '/periode/{period}/aktifkan'
*/
activateForm.patch = (args: { period: number | { id: number } } | [period: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
    action: activate.url(args, {
        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
            _method: 'PATCH',
            ...(options?.query ?? options?.mergeQuery ?? {}),
        }
    }),
    method: 'post',
})

activate.form = activateForm

const periods = {
    index: Object.assign(index, index),
    store: Object.assign(store, store),
    activate: Object.assign(activate, activate),
}

export default periods