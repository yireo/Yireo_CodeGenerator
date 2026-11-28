import {test, expect, configureTheme, openPage} from './code-generator';

export function defineCodeGeneratorTests(theme: string) {
    test.beforeEach(async function ({page}) {
        await configureTheme(page, theme);
    });

    test('renders the homepage without errors', async function ({page}) {
        const pageErrors: string[] = [];
        page.on('pageerror', error => pageErrors.push(error.message));

        await openPage(page, '/');
        await expect(page.locator('body')).toBeVisible();
        expect(pageErrors, 'Uncaught page errors').toEqual([]);
    });

    test('renders the search results page without errors', async function ({page}) {
        await openPage(page, '/catalogsearch/result/?q=test');
        await expect(page.locator('h1')).toBeVisible();
    });
}
