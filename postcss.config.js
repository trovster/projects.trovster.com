import nested from 'postcss-nested'

// The stylesheets nest BEM selectors (`&__inner`, `&--open`), which browsers cannot.
export default {
  plugins: [nested]
}
