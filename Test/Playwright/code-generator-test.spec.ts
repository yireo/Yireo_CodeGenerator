import {test, LUMA_THEME} from './lib/code-generator';
import {defineCodeGeneratorTests} from './lib/code-generator-tests';

test.describe('Code Generator (Luma)', function () {
    defineCodeGeneratorTests(LUMA_THEME);
});
