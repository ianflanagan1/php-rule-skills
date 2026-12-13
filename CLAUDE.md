# php-rule-skills

Scripts in `shared/` are linked into each skill and source that skill's `scripts/rule-kind.sh`, so ShellCheck and the tests reach them through `skills/*/scripts/`, never directly.

## Checks

The git pre-commit hook, `.githooks/pre-commit`, which `task setup` turns on, runs `task pre-commit`. That task refuses to run while the working tree has unstaged changes or untracked files, so commit with `git add -A && git commit -m "…"`. No Claude Code hook checks this project: static-checks leaves alone a project with a `pre-commit` task.

Run each as `devbox run -- task <name>`:

| Task | Runs |
|---|---|
| `fix`, `fix:check` | Nothing: the scripts are formatted by hand |
| `lint` | Nothing: the project has no rules of its own yet |
| `analyze` | ShellCheck on the skills' scripts and the tests |
| `test:unit` | `tests/publish_test.sh`, the only test file fast enough for the hook; or just the test files given after `--` |
| `test:all` (alias `test`) | Every shunit2 test, or just the test files given after `--` |
| `pre-commit` | Refuses unless everything is staged, then `fix`, `lint`, `analyze`, `test:unit`, then `git add -A`; the hook and `task agent:land` run it |
| `check` | `fix:check`, `lint`, `analyze`, `test:all`; for CI |

The hook runs only the tests of `publish.sh`. Before committing a change to anything else the tests cover, run `devbox run -- task check` and see it pass: `scaffold.sh`, `check.sh`, `release.sh` or `lib.sh` in `shared/scripts/`, a skill's `scripts/rule-kind.sh`, `shared/template/` or a skill's `template/`, a skill's `SKILL.md`, or a link between `skills/` and `shared/`.

Parallel agent sessions each work in a slot of the agent worktree pool (`task agent:start`; see `~/projects/agent-worktrees/README.md`), configured by `.agent-worktrees.toml`. A slot is at `~/agent-worktrees/claude/php-rule-skills/slot-NN`, so a path to anything outside the repository must not be relative.

@~/projects/agent-worktrees/AGENT.md
