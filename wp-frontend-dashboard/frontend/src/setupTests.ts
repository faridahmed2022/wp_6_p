/// <reference types="jest" />
/// <reference types="node" />
import '@testing-library/jest-dom'

// Mock window.WPFD global
global.WPFD = {
  api: 'http://localhost/wp-json/',
  nonce: 'test-nonce-value',
  base: '/dashboard/',
}

// Mock fetch if not available
if (!global.fetch) {
  global.fetch = jest.fn()
}

// Suppress console errors in tests (optional)
const originalError = console.error
beforeAll(() => {
  console.error = (...args: any[]) => {
    if (
      typeof args[0] === 'string' &&
      (args[0].includes('Not implemented: HTMLFormElement.prototype.submit') ||
        args[0].includes('Warning: ReactDOM.render'))
    ) {
      return
    }
    originalError.call(console, ...args)
  }
})

afterAll(() => {
  console.error = originalError
})
