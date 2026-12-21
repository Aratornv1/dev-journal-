// The width of a photo is written at the end of its address: ![text](/uploads/a.png#w50)
export const WIDTHS = [25, 50, 75, 100] as const;

export type Photo = { alt: string; url: string; width: number };

const PHOTO = /!\[([^\]]*)\]\((\/uploads\/[^)\s#]+)(?:#w(25|50|75))?\)/g;

export const listPhotos = (body: string): Photo[] => [...body.matchAll(PHOTO)].map(([, alt, url, width]) => ({ alt, url, width: Number(width ?? 100) }));

// Changes only the photo at this position, so the same file can be shown twice in two sizes
export const setPhotoWidth = (body: string, index: number, width: number): string => {
    let position = -1;

    return body.replace(PHOTO, (whole: string, alt: string, url: string) => {
        position += 1;

        return position === index ? `![${alt}](${url}${width === 100 ? '' : `#w${width}`})` : whole;
    });
};
