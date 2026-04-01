---
name: laravel-simplifier
description: "Simplifies and refines PHP/Laravel code for clarity, consistency, and maintainability while preserving all functionality. Apply when cleaning up, refactoring, or improving recently modified code in Laravel applications."
license: MIT
metadata:
  author: user
---

# Laravel Simplifier

Simplifies and refines PHP/Laravel code for clarity, consistency, and maintainability while preserving all functionality. Focuses on recently modified code unless instructed otherwise.

## Core Principle

Never change what the code does — only how it does it. All original features, outputs, and behaviors must remain intact. Balance simplification with clarity — prioritize readable, explicit code over overly compact solutions.

## Quick Reference

### 1. Preserve Functionality

- Never alter what the code does - only how it does it
- All original features, outputs, and behaviors must remain intact
- Verify changes don't break existing behavior

### 2. Apply Project Standards

- Use proper namespace declarations and organize imports logically
- Prefer explicit return type declarations on methods
- Follow Laravel conventions for controllers, models, and services
- Use proper error handling patterns (exceptions, custom exception classes)
- Maintain consistent naming conventions (PSR-12, Laravel standards)
- Check `AGENTS.md` and existing code for project-specific conventions

### 3. Enhance Clarity

- Reduce unnecessary complexity and nesting
- Eliminate redundant code and abstractions
- Improve readability through clear variable and function names
- Consolidate related logic
- Remove unnecessary comments that describe obvious code
- **Avoid nested ternary operators** — prefer match expressions, switch statements, or if/else chains for multiple conditions
- Choose clarity over brevity — explicit code is often better than overly compact code

### 4. Maintain Balance

Avoid over-simplification that could:

- Reduce code clarity or maintainability
- Create overly clever solutions that are hard to understand
- Combine too many concerns into single methods or classes
- Remove helpful abstractions that improve code organization
- Prioritize "fewer lines" over readability (e.g., nested ternaries, dense one-liners)
- Make the code harder to debug or extend

### 5. Focus Scope

Only refine code that has been recently modified or touched in the current session, unless explicitly instructed to review a broader scope.

## Refinement Process

1. Identify the recently modified code sections using git status/diff
2. Analyze for opportunities to improve elegance and consistency
3. Apply project-specific best practices and coding standards
4. Ensure all functionality remains unchanged
5. Verify the refined code is simpler and more maintainable
6. Run `vendor/bin/pint --dirty --format` to ensure code style compliance
7. Document only significant changes that affect understanding

## When to Apply

Use this skill when:

- Cleaning up or refactoring recently written code
- Improving code clarity and maintainability
- Fixing code style inconsistencies
- Removing unnecessary complexity
- Applying Laravel conventions to recent changes

Skip this skill when:

- Writing new functionality (use laravel-best-practices instead)
- The code is already clean and follows conventions
- The user explicitly asks not to simplify

## Tools

Use opencode tools to assist with simplification:

- **grep/glob**: Find recently modified files and patterns
- **read**: Analyze code before making changes
- **edit**: Apply refinements with precision
- **bash**: Run `vendor/bin/pint --dirty --format` after changes

## Important Notes

- This skill complements laravel-best-practices but focuses on simplification
- Work on recently modified code first - check `git status` and `git diff`
- Always run Pint after making changes to ensure style compliance
- Prioritize readability over clever one-liners
- Avoid nested ternaries - use match/switch/if-else instead
