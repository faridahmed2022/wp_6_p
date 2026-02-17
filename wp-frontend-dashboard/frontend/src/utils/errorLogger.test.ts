/// <reference types="jest" />
/// <reference types="node" />
import { describe, it, expect, beforeEach, afterEach } from '@jest/globals'
import errorLogger from '../utils/errorLogger'

describe('Error Logger Utility', () => {
  beforeEach(() => {
    // Clear stored logs before each test
    errorLogger.clearStoredLogs()
  })

  afterEach(() => {
    errorLogger.clearStoredLogs()
  })

  it('should log debug messages', () => {
    const consoleSpy = jest.spyOn(console, 'log')

    errorLogger.debug('Test debug message', { key: 'value' })

    expect(consoleSpy).toHaveBeenCalled()
    consoleSpy.mockRestore()
  })

  it('should log info messages', () => {
    const consoleSpy = jest.spyOn(console, 'log')

    errorLogger.info('Test info message')

    expect(consoleSpy).toHaveBeenCalled()
    consoleSpy.mockRestore()
  })

  it('should log warning messages', () => {
    const consoleSpy = jest.spyOn(console, 'log')

    errorLogger.warn('Test warning message')

    expect(consoleSpy).toHaveBeenCalled()
    consoleSpy.mockRestore()
  })

  it('should log error with stack trace', () => {
    const consoleSpy = jest.spyOn(console, 'log')
    const testError = new Error('Test error')

    errorLogger.error('An error occurred', testError)

    expect(consoleSpy).toHaveBeenCalled()
    consoleSpy.mockRestore()
  })

  it('should log critical errors', () => {
    const consoleSpy = jest.spyOn(console, 'log')
    const testError = new Error('Critical error')

    errorLogger.critical('Critical issue', testError)

    expect(consoleSpy).toHaveBeenCalled()
    consoleSpy.mockRestore()
  })

  it('should store logs in local storage', () => {
    errorLogger.info('Test message', { userId: 123 })

    const storedLogs = errorLogger.getStoredLogs()
    expect(storedLogs.length).toBeGreaterThan(0)
    expect(storedLogs[0]).toHaveProperty('message', 'Test message')
    expect(storedLogs[0]).toHaveProperty('level', 'info')
  })

  it('should include context in logs', () => {
    const context = { userId: 1, page: '/dashboard' }
    errorLogger.error('Test error', new Error('error'), context)

    const storedLogs = errorLogger.getStoredLogs()
    expect(storedLogs[0].context).toEqual(context)
  })

  it('should include error stack trace in logs', () => {
    const testError = new Error('Test error')
    errorLogger.error('An error occurred', testError)

    const storedLogs = errorLogger.getStoredLogs()
    expect(storedLogs[0].error).toBeDefined()
    expect(storedLogs[0].error.message).toBe('Test error')
    expect(storedLogs[0].error.stack).toBeDefined()
  })

  it('should retrieve stored logs', () => {
    errorLogger.info('Log 1')
    errorLogger.warn('Log 2')
    errorLogger.error('Log 3', new Error('error'))

    const logs = errorLogger.getStoredLogs()
    expect(logs).toHaveLength(3)
  })

  it('should clear stored logs', () => {
    errorLogger.info('Log 1')
    errorLogger.info('Log 2')

    expect(errorLogger.getStoredLogs().length).toBeGreaterThan(0)

    errorLogger.clearStoredLogs()

    expect(errorLogger.getStoredLogs()).toHaveLength(0)
  })

  it('should limit stored logs to 50 entries', () => {
    // Add more than 50 logs
    for (let i = 0; i < 60; i++) {
      errorLogger.info(`Log ${i}`)
    }

    const logs = errorLogger.getStoredLogs()
    expect(logs.length).toBeLessThanOrEqual(50)
  })

  it('should include timestamp in logs', () => {
    errorLogger.info('Timestamped log')

    const logs = errorLogger.getStoredLogs()
    expect(logs[0]).toHaveProperty('timestamp')
    expect(logs[0].timestamp).toMatch(/\d{4}-\d{2}-\d{2}T/)
  })

  it('should handle errors without error object', () => {
    errorLogger.warn('Warning without error object')

    const logs = errorLogger.getStoredLogs()
    expect(logs[0].error).toBeNull()
  })

  it('should handle missing context gracefully', () => {
    errorLogger.info('Message without context')

    const logs = errorLogger.getStoredLogs()
    expect(logs[0]).toHaveProperty('context')
    expect(logs[0].context).toBeUndefined()
  })
})
