// POST for the editor helpers, which answer with JSON instead of an Inertia page
export const postJson = async <T>(url: string, body: FormData): Promise<T> => {
    const token = document.cookie.match(/(?:^|; )XSRF-TOKEN=([^;]+)/)?.[1];
    const response = await fetch(url, {
        method: 'POST',
        body,
        headers: { Accept: 'application/json', 'X-XSRF-TOKEN': token ? decodeURIComponent(token) : '' },
    });
    const data = (await response.json().catch(() => ({}))) as { message?: string };

    if (!response.ok) {
        throw new Error(data.message ?? `The request failed (${response.status}).`);
    }

    return data as T;
};
