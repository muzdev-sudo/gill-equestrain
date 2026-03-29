/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        primary: 'var(--bg-primary-light)',
        secondary: 'var(--bg-secondary-light)',
        accent: {
          DEFAULT: 'var(--accent-gold)',
          hover: '#A67342', /* Darker gold for hover on white backgrounds */
        },
        text: {
          light: 'var(--text-dark-main)', /* Maps 'light' tailwind class to the dark text variable */
          muted: 'var(--text-dark-muted)',
        }
      }
    },
  },
  plugins: [],
}

