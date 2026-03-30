import coreAppFunction from "@/core/global/helpers/app/coreAppFunction";

export const urlGenerator = (url = '') => {
    if (!url || typeof url !== 'string') return '';

    const baseUrl = coreAppFunction.baseUrl();
    return url.includes(baseUrl)
        ? url
        : `${baseUrl}/${url.split('/').filter(Boolean).join('/')}`;
};

