export async function apiGet(path, params = {}) {
    const qs = new URLSearchParams(params).toString()
    const res = await fetch(`/api${path}${qs ? `?${qs}` : ''}`, {
        headers: { Accept: 'application/json' },
    })

    const body = await res.json().catch(() => ({}))

    if (!res.ok) {
        // 422 traz { errors: { campo: [mensagens] } }; os demais, { message }
        const message = body.errors
            ? Object.values(body.errors).flat().join(' ')
            : body.message
        throw new Error(message || `Erro inesperado (HTTP ${res.status})`)
    }

    return body // { data, meta }
}