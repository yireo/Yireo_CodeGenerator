import {test, expect, Page} from '@playwright/test';

export const HYVA_THEME = 'Hyva/default-csp';
export const LUMA_THEME = 'Magento/luma';

const token = () => process.env.TEST_TOKEN;

export async function configureTheme(page: Page, theme: string) {
    const response = await page.request.post('/loki_functional_tests/index/configure?token=' + token(), {
        form: {
            config: JSON.stringify({theme, config: {}}),
        },
    });

    const body = await response.text();
    let data: any;
    try {
        data = JSON.parse(body);
    } catch (error) {
        throw new Error(`Configure endpoint returned no JSON (status ${response.status()}): ${body.slice(0, 500)}`);
    }

    if (data.error) {
        throw new Error('Configure error: ' + data.error);
    }

    const themeErrors: string[] = data.result?.theme?.errors ?? [];
    test.skip(themeErrors.some(error => error.includes('not found')), `Theme "${theme}" is not installed`);
    expect(themeErrors, 'Configure theme errors').toEqual([]);
}

export async function openPage(page: Page, path: string) {
    const response = await page.goto(path, {waitUntil: 'load'});
    expect(response, `Response of ${path}`).not.toBeNull();
    expect(response!.status(), `Status of ${path}`).toBe(200);

    const html = await page.content();
    expect(html, `PHP errors on ${path}`).not.toMatch(/Fatal error|Exception #\d|There has been an error processing your request/);
}

export {test, expect};
