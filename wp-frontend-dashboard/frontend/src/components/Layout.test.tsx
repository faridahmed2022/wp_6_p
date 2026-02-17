/// <reference types="jest" />
/// <reference types="node" />
import { describe, it, expect, beforeEach } from '@jest/globals'
import { render, screen } from '@testing-library/react'
import userEvent from '@testing-library/user-event'
import { BrowserRouter } from 'react-router-dom'
import Layout from '../components/Layout'

// Mock AdminMenu
jest.mock('../components/AdminMenu', () => {
  return function MockAdminMenu() {
    return <div data-testid="admin-menu">Admin Menu</div>
  }
})

// Mock useAuthStore
jest.mock('../store/authStore', () => ({
  useAuthStore: () => ({
    user: { id: 1, name: 'Test User' },
  }),
}))

describe('Layout Component - Responsive Design', () => {
  beforeEach(() => {
    // Reset window size
    global.innerWidth = 1024
  })

  it('should render layout on desktop', () => {
    global.innerWidth = 1024
    
    render(
      <BrowserRouter>
        <Layout>
          <div>Test Content</div>
        </Layout>
      </BrowserRouter>
    )

    expect(screen.getByText('Test Content')).toBeInTheDocument()
    expect(screen.getByTestId('admin-menu')).toBeInTheDocument()
  })

  it('should render mobile menu button on small screens', () => {
    global.innerWidth = 500
    window.dispatchEvent(new Event('resize'))

    render(
      <BrowserRouter>
        <Layout>
          <div>Test Content</div>
        </Layout>
      </BrowserRouter>
    )

    // Mobile menu button should be visible
    const menuButton = screen.getAllByRole('button')[0]
    expect(menuButton).toBeInTheDocument()
  })

  it('should have responsive header padding', () => {
    render(
      <BrowserRouter>
        <Layout>
          <div>Test Content</div>
        </Layout>
      </BrowserRouter>
    )

    const header = screen.getByRole('banner')
    expect(header).toHaveClass('px-4', 'md:px-10')
  })

  it('should have responsive main content padding', () => {
    render(
      <BrowserRouter>
        <Layout>
          <div>Test Content</div>
        </Layout>
      </BrowserRouter>
    )

    const main = screen.getByRole('main')
    expect(main).toHaveClass('p-4', 'md:p-8')
  })

  it('should show search input on desktop', () => {
    global.innerWidth = 1024
    
    render(
      <BrowserRouter>
        <Layout>
          <div>Test Content</div>
        </Layout>
      </BrowserRouter>
    )

    const searchInput = screen.getByPlaceholderText(/search/i)
    expect(searchInput).toBeInTheDocument()
  })

  it('should have responsive grid layout in header', () => {
    render(
      <BrowserRouter>
        <Layout>
          <div>Test Content</div>
        </Layout>
      </BrowserRouter>
    )

    const header = screen.getByRole('banner')
    // Should have flex layout
    expect(header).toHaveClass('flex', 'items-center')
  })

  it('should adapt header height for mobile', () => {
    render(
      <BrowserRouter>
        <Layout>
          <div>Test Content</div>
        </Layout>
      </BrowserRouter>
    )

    const header = screen.getByRole('banner')
    expect(header).toHaveClass('h-16', 'md:h-20')
  })
})
