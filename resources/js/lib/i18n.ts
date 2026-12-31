import { usePage } from '@inertiajs/vue3';

export type TranslationGroup = Record<string, string>;
export type Translations = Record<string, TranslationGroup>;

/**
 * Возвращает перевод по ключу вида «группа.ключ» из props.translations.
 *
 * @param translations — объект переводов, переданный из Laravel (lang/ru/*.php)
 * @param key — ключ перевода «группа.ключ»
 * @param replacements — значения для подстановки :placeholder
 */
export function translate(
    translations: Translations | undefined,
    key: string,
    replacements: Record<string, string | number> = {},
): string {
    const [group, item] = key.split('.');
    let text = translations?.[group]?.[item] ?? key;

    for (const [placeholder, value] of Object.entries(replacements)) {
        text = text.replace(`:${placeholder}`, String(value));
    }

    return text;
}

/**
 * Хук локализации для компонентов Vue.
 * Возвращает функцию __(key, replacements), читающую русские строки из lang/ru.
 */
export function useTranslations(): {
    __: (key: string, replacements?: Record<string, string | number>) => string;
} {
    const page = usePage<{ props: { translations?: Translations } }>();

    return {
        __: (key, replacements) =>
            translate(page.props.translations, key, replacements),
    };
}
