/// <reference types="jest" />
/// <reference types="@testing-library/jest-dom" />

declare global {
  // Make jest available as a global variable (it's injected by Jest at runtime)
  var jest: typeof import('@jest/globals').jest
}

export {}
