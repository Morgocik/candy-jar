alias ll='ls -la'
alias la='ls -A'
alias l='ls -CF'

# Helpful Symfony alias for use inside the container
alias sf='php bin/console'

# Color the prompt to clearly indicate working inside the container
export PS1="\[\e[32m\][cj-container]\[\e[m\] \w \$ "
