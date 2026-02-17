/// <reference types="jest" />
/// <reference types="node" />
import { describe, it, expect, beforeEach } from '@jest/globals'
import { render, screen, fireEvent, waitFor } from '@testing-library/react'
import userEvent from '@testing-library/user-event'
import { BrowserRouter } from 'react-router-dom'
import Login from '../pages/Login'

const mockFetch = global.fetch as any

// Mock useNavigate
jest.mock('react-router-dom', () => ({
  ...jest.requireActual('react-router-dom'),
  useNavigate: () => jest.fn(),
}))

describe('Login Component', () => {
  beforeEach(() => {
    mockFetch.mockClear()
  })

  it('should render login form', () => {
    render(
      <BrowserRouter>
        <Login />
      </BrowserRouter>
    )

    expect(screen.getByText('Welcome Back')).toBeInTheDocument()
    expect(screen.getByPlaceholderText('Enter your username')).toBeInTheDocument()
    expect(screen.getByPlaceholderText('Enter your password')).toBeInTheDocument()
  })

  it('should display error from URL params', () => {
    // Mock window.location.search
    Object.defineProperty(window, 'location', {
      value: { search: '?error=admin_required' },
      writable: true,
    })

    render(
      <BrowserRouter>
        <Login />
      </BrowserRouter>
    )

    expect(
      screen.getByText('Only site administrators can access the frontend dashboard')
    ).toBeInTheDocument()
  })

  it('should update username input', async () => {
    const user = userEvent.setup()

    render(
      <BrowserRouter>
        <Login />
      </BrowserRouter>
    )

    const usernameInput = screen.getByPlaceholderText(
      'Enter your username'
    ) as HTMLInputElement
    await user.type(usernameInput, 'testuser')

    expect(usernameInput.value).toBe('testuser')
  })

  it('should update password input', async () => {
    const user = userEvent.setup()

    render(
      <BrowserRouter>
        <Login />
      </BrowserRouter>
    )

    const passwordInput = screen.getByPlaceholderText(
      'Enter your password'
    ) as HTMLInputElement
    await user.type(passwordInput, 'password123')

    expect(passwordInput.value).toBe('password123')
  })

  it('should show error message on failed login', async () => {
    mockFetch.mockResolvedValueOnce({
      ok: false,
      json: async () => ({ message: 'Invalid credentials' }),
    })

    const user = userEvent.setup()

    render(
      <BrowserRouter>
        <Login />
      </BrowserRouter>
    )

    const usernameInput = screen.getByPlaceholderText('Enter your username')
    const passwordInput = screen.getByPlaceholderText('Enter your password')
    const loginButton = screen.getByRole('button', { name: /sign in/i })

    await user.type(usernameInput, 'testuser')
    await user.type(passwordInput, 'wrongpass')
    await user.click(loginButton)

    await waitFor(() => {
      expect(screen.getByText('Invalid credentials')).toBeInTheDocument()
    })
  })

  it('should require username before submitting', async () => {
    const user = userEvent.setup()

    render(
      <BrowserRouter>
        <Login />
      </BrowserRouter>
    )

    const usernameInput = screen.getByPlaceholderText(
      'Enter your username'
    ) as HTMLInputElement
    const passwordInput = screen.getByPlaceholderText(
      'Enter your password'
    ) as HTMLInputElement

    // HTML5 validation should prevent submit
    expect(usernameInput.required).toBe(true)
    expect(passwordInput.required).toBe(true)
  })

  it('should send login request with nonce', async () => {
    mockFetch.mockResolvedValueOnce({
      ok: true,
      json: async () => ({ id: 1, name: 'Test User' }),
    })

    const user = userEvent.setup()

    render(
      <BrowserRouter>
        <Login />
      </BrowserRouter>
    )

    const usernameInput = screen.getByPlaceholderText('Enter your username')
    const passwordInput = screen.getByPlaceholderText('Enter your password')
    const loginButton = screen.getByRole('button', { name: /sign in/i })

    await user.type(usernameInput, 'testuser')
    await user.type(passwordInput, 'password123')
    await user.click(loginButton)

    await waitFor(() => {
      const fetchCall = mockFetch.mock.calls[0]
      expect(fetchCall[1]).toHaveProperty('headers')
      expect(fetchCall[1].headers['X-WP-Nonce']).toBeDefined()
    })
  })
})
