/// <reference types="jest" />
import { describe, it, expect } from '@jest/globals'
import { render, screen } from '@testing-library/react'
import { BrowserRouter } from 'react-router-dom'
import { MenuBadge } from '../components/MenuBadge'

describe('MenuBadge Component', () => {
  it('should render badge with count', () => {
    render(
      <BrowserRouter>
        <MenuBadge count={5} />
      </BrowserRouter>
    )

    const badge = screen.getByText('5')
    expect(badge).toBeInTheDocument()
    expect(badge).toHaveClass('bg-red-500')
  })

  it('should not render badge when count is 0', () => {
    const { container } = render(
      <BrowserRouter>
        <MenuBadge count={0} />
      </BrowserRouter>
    )

    const badge = container.querySelector('[class*="bg-red-500"]')
    expect(badge).not.toBeInTheDocument()
  })

  it('should render badge when count is greater than 0', () => {
    render(
      <BrowserRouter>
        <MenuBadge count={10} />
      </BrowserRouter>
    )

    const badge = screen.getByText('10')
    expect(badge).toBeInTheDocument()
  })

  it('should handle null count gracefully', () => {
    const { container } = render(
      <BrowserRouter>
        <MenuBadge count={null} />
      </BrowserRouter>
    )

    const badge = container.querySelector('[class*="bg-red-500"]')
    expect(badge).not.toBeInTheDocument()
  })

  it('should have correct styling classes', () => {
    render(
      <BrowserRouter>
        <MenuBadge count={3} />
      </BrowserRouter>
    )

    const badge = screen.getByText('3')
    expect(badge.parentElement).toHaveClass('absolute')
  })
})
