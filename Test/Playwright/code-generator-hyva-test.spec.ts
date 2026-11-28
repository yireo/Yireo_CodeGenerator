import {test, HYVA_THEME} from './lib/code-generator';
import {defineCodeGeneratorTests} from './lib/code-generator-tests';

test.describe('Code Generator (Hyva)', function () {
    defineCodeGeneratorTests(HYVA_THEME);
});
