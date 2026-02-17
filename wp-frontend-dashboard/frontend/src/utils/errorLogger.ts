/**
 * Error Logging Service
 * Integrates with external error tracking (Sentry recommended)
 * Falls back to console if service unavailable
 */

interface ErrorContext {
  [key: string]: any
}

class ErrorLogger {
  private serviceEnabled: boolean = false

  constructor() {
    // Initialize external error service if available
    this.initializeService()
  }

  /**
   * Initialize external error tracking service (Sentry)
   */
  private initializeService(): void {
    // Check if Sentry is configured
    const sentryDSN = (window as any).WPFD?.sentry_dsn
    if (sentryDSN) {
      try {
        this.loadSentry()
      } catch (error) {
        console.warn('Failed to initialize Sentry:', error)
      }
    }
  }

  /**
   * Dynamically load Sentry (or replace with your error service)
   */
  private loadSentry(): void {
    // This would typically use: import * as Sentry from "@sentry/react"
    // For now, we'll set up a stub that can be enhanced later
    this.serviceEnabled = true

    // Example: Initialize Sentry
    // Sentry.init({
    //   dsn: this.serviceDSN,
    //   environment: process.env.NODE_ENV,
    //   tracesSampleRate: 1.0,
    // })
  }

  /**
   * Log a message with context
   */
  log(
    level: string,
    message: string,
    context?: ErrorContext,
    error?: Error
  ): void {
    const timestamp = new Date().toISOString()
    const logEntry = {
      timestamp,
      level,
      message,
      context,
      error: error ? { message: error.message, stack: error.stack } : null,
    }

    // Log to console
    this.logToConsole(level, message, context, error)

    // Send to external service
    if (this.serviceEnabled) {
      this.sendToService(logEntry)
    }

    // Store in local storage for debugging
    this.storeLocally(logEntry)
  }

  /**
   * Log debug message
   */
  debug(message: string, context?: ErrorContext): void {
    this.log('debug', message, context)
  }

  /**
   * Log info message
   */
  info(message: string, context?: ErrorContext): void {
    this.log('info', message, context)
  }

  /**
   * Log warning message
   */
  warn(message: string, context?: ErrorContext): void {
    this.log('warning', message, context)
  }

  /**
   * Log error with stack trace
   */
  error(message: string, error?: Error, context?: ErrorContext): void {
    this.log('error', message, context, error)
  }

  /**
   * Log critical error that requires immediate attention
   */
  critical(message: string, error?: Error, context?: ErrorContext): void {
    this.log('critical', message, context, error)
    // Could trigger alerts/notifications here
  }

  /**
   * Log to browser console
   */
  private logToConsole(
    level: string,
    message: string,
    context?: ErrorContext,
    error?: Error
  ): void {
    const style = this.getConsoleStyle(level)
    const contextStr = context ? JSON.stringify(context) : ''
    const errorStr = error ? `\n${error.stack}` : ''

    console.log(
      `%c[${level.toUpperCase()}] ${message}`,
      style,
      contextStr || '',
      errorStr || ''
    )
  }

  /**
   * Get console styling
   */
  private getConsoleStyle(level: string): string {
    const styles: { [key: string]: string } = {
      debug: 'color: #888; font-weight: bold;',
      info: 'color: #0066cc; font-weight: bold;',
      warning: 'color: #ff9900; font-weight: bold;',
      error: 'color: #cc0000; font-weight: bold;',
      critical: 'color: #cc0000; font-weight: bold; background: #ffeeee;',
    }
    return styles[level] || ''
  }

  /**
   * Send log to external service
   */
  private sendToService(logEntry: any): void {
    try {
      // Send to external error tracking service
      // Example with Sentry:
      // if ((window as any).Sentry) {
      //   (window as any).Sentry.captureMessage(logEntry.message, logEntry.level)
      // }

      // Fallback: Send to custom backend endpoint
      fetch((window as any).WPFD?.api + 'wpfd/v1/logs', {
        method: 'POST',
        credentials: 'include',
        headers: {
          'Content-Type': 'application/json',
          'X-WP-Nonce': (window as any).WPFD?.nonce || '',
        },
        body: JSON.stringify(logEntry),
      }).catch(() => {
        // Silently fail if logging endpoint unavailable
      })
    } catch (error) {
      // Fail silently to avoid error loop
    }
  }

  /**
   * Store log entries in local storage for debugging
   */
  private storeLocally(logEntry: any): void {
    try {
      const logs = JSON.parse(
        localStorage.getItem('wpfd_logs') || '[]'
      ) as any[]
      logs.push(logEntry)

      // Keep only last 50 entries
      if (logs.length > 50) {
        logs.shift()
      }

      localStorage.setItem('wpfd_logs', JSON.stringify(logs))
    } catch (error) {
      // Fail silently
    }
  }

  /**
   * Retrieve stored logs
   */
  getStoredLogs(): any[] {
    try {
      return JSON.parse(localStorage.getItem('wpfd_logs') || '[]')
    } catch {
      return []
    }
  }

  /**
   * Clear stored logs
   */
  clearStoredLogs(): void {
    try {
      localStorage.removeItem('wpfd_logs')
    } catch {
      // Fail silently
    }
  }
}

// Export singleton instance
export const errorLogger = new ErrorLogger()

// Export for use in other modules
export default errorLogger
