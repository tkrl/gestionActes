/** @type {import('tailwindcss').Config} */
export default {
  darkMode: 'class',
  content: [
    './resources/views/**/*.blade.php',
    './resources/js/**/*.js',
  ],
  theme: {
    extend: {
      colors: {
        primary: 'rgb(var(--color-primary) / <alpha-value>)',
        'primary-dark': 'rgb(var(--color-primary-dark) / <alpha-value>)',
        'primary-light': 'rgb(var(--color-primary-light) / <alpha-value>)',

        'background-light': 'rgb(var(--color-bg-light) / <alpha-value>)',
        'background-dark': 'rgb(var(--color-bg-dark) / <alpha-value>)',

        'card-light': 'rgb(var(--color-card-light) / <alpha-value>)',
        'card-dark': 'rgb(var(--color-card-dark) / <alpha-value>)',

        'text-main': 'rgb(var(--color-text-main) / <alpha-value>)',
        'text-secondary': 'rgb(var(--color-text-secondary) / <alpha-value>)',

        'border-light': 'rgb(var(--color-border-light) / <alpha-value>)',
        'border-dark': 'rgb(var(--color-border-dark) / <alpha-value>)',
      },
      fontFamily: {
        display: ['Public Sans', 'Noto Sans', 'sans-serif'],
        body: ['Public Sans', 'Noto Sans', 'sans-serif'],
      },
      borderRadius: {
        DEFAULT: '0.25rem',
        lg: '0.5rem',
        xl: '0.75rem',
        full: '9999px',
      },
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
    require('@tailwindcss/container-queries'),
  ],
};
