/// <reference types="jest" />
/// <reference types="node" />
import { describe, it, expect, beforeEach } from '@jest/globals'
import { renderHook, waitFor } from '@testing-library/react'
import { useAdminMenu } from '../hooks/useAdminMenu'

const mockFetch = global.fetch as any

describe('useAdminMenu', () => {
  beforeEach(() => {
    mockFetch.mockClear()
  })

  it('should initialize with empty menu items', () => {
    const { result } = renderHook(() => useAdminMenu())
    expect(result.current.menuItems).toEqual([])
    expect(result.current.loading).toBe(true)
  })

  it('should fetch menu items successfully', async () => {
    const mockMenuData = {
      menu_items: [
        {
          id: '1',
          label: 'Dashboard',
          icon: 'home',
          url: '/dashboard',
          position: 0,
          capability: 'read',
          menu_slug: 'dashboard.php',
          badge_count: null,
          is_current: true,
          submenu: [],
        },
      ],
      current_page: '/dashboard',
      user_id: 1,
      user_capabilities: 'administrator',
    }

    mockFetch.mockResolvedValueOnce({
      ok: true,
      json: async () => mockMenuData,
    })

    mockFetch.mockResolvedValueOnce({
      ok: true,
      json: async () => ({ pending_posts: 0 }),
    })

    const { result } = renderHook(() => useAdminMenu())

    await waitFor(() => {
      expect(result.current.menuItems.length).toBeGreaterThan(0)
    })

    expect(result.current.loading).toBe(false)
    expect(result.current.error).toBeNull()
  })

  it('should handle fetch errors gracefully', async () => {
    mockFetch.mockRejectedValueOnce(
      new Error('Network error')
    )

    const { result } = renderHook(() => useAdminMenu())

    await waitFor(() => {
      expect(result.current.loading).toBe(false)
    })

    expect(result.current.menuItems).toEqual([])
    expect(result.current.error).toBeTruthy()
  })

  it('should include credentials in fetch requests', async () => {
    mockFetch.mockResolvedValueOnce({
      ok: true,
      json: async () => ({ menu_items: [] }),
    })

    renderHook(() => useAdminMenu())

    await waitFor(() => {
      expect(mockFetch).toHaveBeenCalled()
    })

    const fetchCall = mockFetch.mock.calls[0]
    expect(fetchCall[1]).toHaveProperty('credentials', 'include')
    expect(fetchCall[1]).toHaveProperty('headers')
    expect(fetchCall[1].headers['X-WP-Nonce']).toBeDefined()
  })
})
