/// <reference types="jest" />
/// <reference types="node" />
import { describe, it, expect, beforeEach } from '@jest/globals'
import { renderHook, act } from '@testing-library/react'
import { useAuthStore } from '../store/authStore'

describe('authStore', () => {
  beforeEach(() => {
    // Reset store state before each test
    const { result } = renderHook(() => useAuthStore())
    act(() => {
      result.current.setUser(null)
      result.current.setLoading(false)
    })
  })

  it('should initialize with null user and loading false', () => {
    const { result } = renderHook(() => useAuthStore())
    expect(result.current.user).toBeNull()
    expect(result.current.loading).toBe(false)
  })

  it('should set user successfully', () => {
    const { result } = renderHook(() => useAuthStore())
    const testUser = { id: 1, name: 'Test User' }

    act(() => {
      result.current.setUser(testUser)
    })

    expect(result.current.user).toEqual(testUser)
    expect(result.current.user?.id).toBe(1)
    expect(result.current.user?.name).toBe('Test User')
  })

  it('should set loading state', () => {
    const { result } = renderHook(() => useAuthStore())

    act(() => {
      result.current.setLoading(true)
    })

    expect(result.current.loading).toBe(true)

    act(() => {
      result.current.setLoading(false)
    })

    expect(result.current.loading).toBe(false)
  })

  it('should clear user when set to null', () => {
    const { result } = renderHook(() => useAuthStore())
    const testUser = { id: 1, name: 'Test User' }

    act(() => {
      result.current.setUser(testUser)
    })

    expect(result.current.user).toEqual(testUser)

    act(() => {
      result.current.setUser(null)
    })

    expect(result.current.user).toBeNull()
  })
})
