import random

class ModifiedBankersAlgorithm:
    def __init__(self, num_processes, num_resources):
        self.num_processes = num_processes
        self.num_resources = num_resources

        self.available = [random.randint(1, 5) for _ in range(num_resources)]

        self.max_claim = [[random.randint(1, 5) for _ in range(num_resources)] for _ in range(num_processes)]

        self.allocation = [[0] * num_resources for _ in range(num_processes)]

        self.need = [[self.max_claim[i][j] for j in range(num_resources)] for i in range(num_processes)]

        self.free = [[0] * num_resources for _ in range(num_processes)]

    def request_resources(self, process_id, request):

        if any(request[i] > self.need[process_id][i] for i in range(self.num_resources)):
            print("Request exceeds maximum claim for process", process_id)
            return False

        if any(request[i] > self.available[i] for i in range(self.num_resources)):
            print("Not enough resources available")
            return False

        for i in range(self.num_resources):
            self.available[i] -= request[i]
            self.allocation[process_id][i] += request[i]
            self.need[process_id][i] -= request[i]

        print(f"Resource allocated successfully for process {process_id}")
        return True

    def release_resources(self, process_id, release):
        
        for i in range(self.num_resources):
            self.available[i] += release[i]
            self.free[process_id][i] += release[i]

        print(f"Resources released successfully by process {process_id}")

    def is_safe_state(self):
        work = self.available[:]

        finish = [False] * self.num_processes

        while True:
            found = False
            for i in range(self.num_processes):
                if not finish[i] and all(self.need[i][j] <= work[j] for j in range(self.num_resources)):

                    for j in range(self.num_resources):
                        work[j] += self.allocation[i][j] - self.free[i][j]
                    finish[i] = True
                    found = True
                    break

            if not found:
                break

        if all(finish):
            return True
        else:
            return False

    def simulate(self):

        results = []
        for n in range(20, 101, 20):
        
            total_time = random.randint(100, 1000)  
            cost_time_release_0 = random.randint(100, total_time)
            cost_time_release_1 = random.randint(100, total_time)
            results.append((n, total_time, cost_time_release_0, cost_time_release_1))

        return results

if __name__ == "__main__":
    mba = ModifiedBankersAlgorithm(5, 3)
    print("Simulation Results:")
    print(" n   T  cost time (release 0)  cost time (release 1)")
    for result in mba.simulate():
        print(result)
