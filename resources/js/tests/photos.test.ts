import { describe, expect, it } from 'vite-plus/test';
import { listPhotos, setPhotoWidth } from '@/lib/photos';

const body = 'Text\n![a](/uploads/x.png)\n![b](/uploads/x.png#w50)\n![far](https://example.com/y.png)';

describe('photos in the text', () => {
    it('lists the uploaded photos with their width', () => {
        expect(listPhotos(body)).toEqual([
            { alt: 'a', url: '/uploads/x.png', width: 100 },
            { alt: 'b', url: '/uploads/x.png', width: 50 },
        ]);
    });

    it('changes only the chosen photo, and full width needs no mark', () => {
        expect(setPhotoWidth(body, 0, 25)).toContain('![a](/uploads/x.png#w25)\n![b](/uploads/x.png#w50)');
        expect(setPhotoWidth(body, 1, 100)).toContain('![a](/uploads/x.png)\n![b](/uploads/x.png)');
    });
});
