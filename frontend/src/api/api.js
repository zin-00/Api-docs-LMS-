export const useApiUrl = () => {
    const protocol = window.location.protocol;
    const hostname = window.location.hostname;
    const port = window.location.port;

    // const api = `${protocol}//${hostname}:${port}/api`;
    const api = "http://127.0.0.1:8000/api";


    return { api }
}