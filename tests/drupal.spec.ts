import { test, expect } from '@playwright/test';

// Smoke tests: they only check that the site installed cleanly and Drupal can
// serve pages, not what content a fresh install ships with.

test('serves the login page', async ({ page }) => {
  const response = await page.goto('/user/login');

  expect(response?.status()).toBe(200);
  await expect(page.getByLabel(/username|email/i)).toBeVisible();
  await expect(page.getByLabel('Password')).toBeVisible();
});

test('front page does not error', async ({ page }) => {
  const response = await page.goto('/');

  // A fresh install has no front page content, so a 404 is fine; a server
  // error means the install is broken.
  expect(response?.status()).toBeLessThan(500);
});
