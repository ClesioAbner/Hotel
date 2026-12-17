import * as blade from '@shufo/prettier-plugin-blade';

// O plugin de Blade escreve os fins de linha do Windows, mesmo com "endOfLine": "lf".
// Aqui trocam-se pelos que o resto do projecto usa. Pode ser apagado quando o plugin o corrigir.
const parse = async (...args) => {
    const ast = await blade.parsers.blade.parse(...args);

    return { ...ast, body: ast.body.replaceAll('\r\n', '\n') };
};

export const { languages, options, defaultOptions, printers } = blade;
export const parsers = { blade: { ...blade.parsers.blade, parse } };
